<?php

declare(strict_types=1);

namespace Polaris\Vehicle\Controller;

use Doctrine\ORM\Exception\ORMException;
use Polaris\Account\Entity\User;
use Polaris\Shared\Service\Enum\ToastVariant;
use Polaris\Vehicle\Form\Model\VehicleAddFormData;
use Polaris\Vehicle\Form\VehicleAddType;
use Polaris\Vehicle\Service\Enum\VehicleRejection;
use Polaris\Vehicle\Service\Exception\VehicleLimitReached;
use Polaris\Vehicle\Service\Exception\VehicleRejected;
use Polaris\Vehicle\Service\ManualVehicleAdder;
use Polaris\Vehicle\Service\VehicleQuota;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Adds a vehicle from a VIN and a name, for users with no Tesla connection (or no console). The vehicle is created for
 * the signed-in user and is never read through the Tesla API: its readings are entered by hand.
 */
final class VehicleAddController extends AbstractController
{
    public const string STATUS_READY = 'ready';
    public const string STATUS_LIMIT_REACHED = 'limit_reached';

    public function __construct(
        private readonly ManualVehicleAdder $adder,
        private readonly VehicleQuota $quota,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * @throws ORMException
     */
    // Before the routes with a vehicle id, which would read "new" as an id.
    #[Route('/vehicles/new', name: 'vehicle_add', methods: ['GET', 'POST'], priority: 10)]
    public function __invoke(Request $request, #[CurrentUser] User $user): Response
    {
        // An owner at the limit has nothing to fill in.
        if (0 === $this->quota->remaining($user)) {
            return $this->render('vehicle/add.html.twig', ['status' => self::STATUS_LIMIT_REACHED]);
        }

        $form = $this->createForm(VehicleAddType::class, new VehicleAddFormData());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var VehicleAddFormData $data */
            $data = $form->getData();

            try {
                $vehicle = $this->adder->add($user, (string) $data->vin, (string) $data->name);
            } catch (VehicleRejected $rejected) {
                $field = VehicleRejection::InvalidName === $rejected->reason ? 'name' : 'vin';
                $form->get($field)->addError(
                    new FormError($this->translator->trans($rejected->reason->value, [], 'vehicle')),
                );

                return $this->ready($form);
            } catch (VehicleLimitReached $limit) {
                $this->addFlash(
                    ToastVariant::Danger->value,
                    $this->translator->trans('flash.add_limit_reached', ['limit' => $limit->limit], 'vehicle'),
                );

                return $this->ready($form);
            }

            $this->addFlash(
                ToastVariant::Success->value,
                $this->translator->trans('flash.added', ['name' => $vehicle->getName()], 'vehicle'),
            );

            return $this->redirectToRoute('dashboard_home');
        }

        return $this->ready($form);
    }

    /**
     * @param FormInterface<VehicleAddFormData> $form
     */
    private function ready(FormInterface $form): Response
    {
        return $this->render(
            'vehicle/add.html.twig',
            ['status' => self::STATUS_READY, 'form' => $form],
            new Response(status: $form->isSubmitted() ? Response::HTTP_UNPROCESSABLE_ENTITY : Response::HTTP_OK),
        );
    }
}
