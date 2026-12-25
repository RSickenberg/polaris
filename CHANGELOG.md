# Changelog

## [0.8.0](https://github.com/RSickenberg/polaris/compare/v0.7.0...v0.8.0) (2026-12-25)

### Features

* **dashboard:** order the pace cards even, current, from now on ([b08489d](https://github.com/RSickenberg/polaris/commit/b08489dda439e2a7d6f19256608c605e1befa5fb))
* **logo:** added same gauge icon as the web front ([5dca3d6](https://github.com/RSickenberg/polaris/commit/5dca3d6139dacf51902a06a6d2100a0ecc549631))
* make the name the app shows configurable ([1ce1637](https://github.com/RSickenberg/polaris/commit/1ce163700c4acea49e47307b9e2a10a39c072585))
* **vehicle:** add a vehicle by hand from the web interface ([c8c6fc9](https://github.com/RSickenberg/polaris/commit/c8c6fc959ac72aaea29448bf361ce976ece7f431))

### Bug Fixes

* **dashboard:** keep the Live badge on the today row all day ([93defd2](https://github.com/RSickenberg/polaris/commit/93defd2082506ce62c298d06283e1ce31f2f2236))
* **deps:** adapt error reporting to sentry-symfony 6 ([6f0b1fd](https://github.com/RSickenberg/polaris/commit/6f0b1fdf99d4ecacd8e5317ba1afb88fea7ec651))
* **request:** fixed issue with request stack on stateless approach ([2eafe6c](https://github.com/RSickenberg/polaris/commit/2eafe6cccf222d78f4b1dedc709f3d8d68252024))
* **vehicle:** keep the app name out of the add page text ([f8c1a65](https://github.com/RSickenberg/polaris/commit/f8c1a658e4b8c85d04ede3520b5dc4f19f1dd2a9))
* **vehicle:** type the form of the add page for PHPStan ([6ea122c](https://github.com/RSickenberg/polaris/commit/6ea122c9d250b2f56a43786d8ee97a0f1ff6757a))

## [0.7.0](https://github.com/RSickenberg/polaris/compare/v0.6.0...v0.7.0) (2026-11-22)

### Features

* **bundles:** Allow hosted layer to inject more bundles if required ([6b07fa7](https://github.com/RSickenberg/polaris/commit/6b07fa7d913bdcd1755d7d21becd609cdb9fac53)), closes [#131](https://github.com/RSickenberg/polaris/issues/131)
* **dashboard:** compare the margin instead of the projected end ([e9a2865](https://github.com/RSickenberg/polaris/commit/e9a286535b0a1c535b83325bf2039b416ce0380d))
* **dashboard:** fit the chart's y axis to the zoomed range ([a17a0d8](https://github.com/RSickenberg/polaris/commit/a17a0d8312f09c9424e38c8edcf7940247a862a7))
* **dashboard:** say which reading and snapshot the predictions come from ([352c4e8](https://github.com/RSickenberg/polaris/commit/352c4e838a5442dc11f333685383ea37bdbe1775))
* **dashboard:** show the midnight of the reference projection, not when it was computed ([92e8ff1](https://github.com/RSickenberg/polaris/commit/92e8ff18b1ce2ace744bb5e2602f33ad65873a04))
* **dashboard:** show the pace comparison before the budget one ([a7d8142](https://github.com/RSickenberg/polaris/commit/a7d8142dbcf95f6c7b4bd3f8926225da8c83ad83))
* **extension:** add PublicRequestMatcher and move the vehicle list to /dashboard ([4d65e45](https://github.com/RSickenberg/polaris/commit/4d65e4595c1c668fb0a3a11b3212759d4e19b191))
* **lease:** order the lease cards projection first on a phone ([0916276](https://github.com/RSickenberg/polaris/commit/091627633545f6ea5828189da83019d156c42545))
* **make:** add dump and import targets for the database ([9905b78](https://github.com/RSickenberg/polaris/commit/9905b787c38b279b470ddc88cd8113a6dd8a0aa8))

### Bug Fixes

* **ci:** inherit secrets when calling docker.yml from nightly and release workflows ([2647621](https://github.com/RSickenberg/polaris/commit/264762118ce626ea36ae2fd815312bc7701ceed6))
* **dashboard:** keep the chart's own y axis for windows that reach the end of the data ([a992690](https://github.com/RSickenberg/polaris/commit/a992690c41c073363241eb8446e12a3c07aec6bb))
* **dashboard:** keep the chart's own y axis when the zoom shows all the data ([b61100b](https://github.com/RSickenberg/polaris/commit/b61100b7be9628e438c9c10592a19c8615dbac91))
* **dashboard:** tidy the comparison panels ([3ee9a33](https://github.com/RSickenberg/polaris/commit/3ee9a3341d2dcdfb8e803c038eb835e3b186f537))
* **reading:** move an imported verification to the latest reading and recalculate snapshots ([9a5129b](https://github.com/RSickenberg/polaris/commit/9a5129b569dd075f6ca9bc60dd2a9e36fc9fd7b8))

## [0.6.0](https://github.com/RSickenberg/polaris/compare/v0.5.0...v0.6.0) (2026-11-10)

### Features

* **account:** add a "remember me" option to the login ([6d6daaf](https://github.com/RSickenberg/polaris/commit/6d6daafb3fca97eee21a8127a3a8d91ac80e1bbb))
* **dashboard:** better ui for "live data" ([2b9a951](https://github.com/RSickenberg/polaris/commit/2b9a951c796806873a23471107054c5744fed838))
* **dashboard:** redesign the help dialogs with icons, cards and an example row ([1e87dc5](https://github.com/RSickenberg/polaris/commit/1e87dc5fa897fb1e8b4cc06dd5145a5c9d35f9c1))
* **dashboard:** show where the lease stands on each home card ([966c65d](https://github.com/RSickenberg/polaris/commit/966c65d5c82b2c8be64b42ef6ea70f154fb496ef))
* **lease:** count driving between readings in the owner's driving hours ([d34131b](https://github.com/RSickenberg/polaris/commit/d34131bf93d06a85d158f9f9e606ac15389098aa))
* **lease:** let the owner compare "Today" with the whole day ([db93e39](https://github.com/RSickenberg/polaris/commit/db93e3978e54150f944a2f14d303dc2167a4cc8c))
* **lease:** log the change of the newest prediction after a snapshot recalculation ([684327b](https://github.com/RSickenberg/polaris/commit/684327bf81eba6d95205c105222e7b6978a1818b))
* **lease:** recalculate projection snapshots when the lease terms change ([cbf4ec8](https://github.com/RSickenberg/polaris/commit/cbf4ec87e61ba9578e14ab6b61a8fe416704f580))

### Bug Fixes

* **dashboard:** anchor the comparison panels on the owner's current day ([889af32](https://github.com/RSickenberg/polaris/commit/889af324c42c5a0ced79eed6b454100c03622069))
* **dashboard:** clearer help for the comparison panels ([5607564](https://github.com/RSickenberg/polaris/commit/560756422337cfc663362196f543eda2f4feda03))
* **dashboard:** draw the chart again from scratch when its data changes ([c9e88cc](https://github.com/RSickenberg/polaris/commit/c9e88ccc60b9fc586857580ea49a90700eb14403))
* **dashboard:** keep the chart range when Turbo's morph reconnects the controller ([8ae0f44](https://github.com/RSickenberg/polaris/commit/8ae0f4484fc3d560fd95ab015773c76922725020))
* **lease:** ignore verifications recorded after the midnight in a projection snapshot ([fb7d004](https://github.com/RSickenberg/polaris/commit/fb7d0041f9a5b64e05eb2cd624dcc5e4a0ddb662))
* **lease:** put the terms.title key inside the body of lease.fr.xlf ([831cf70](https://github.com/RSickenberg/polaris/commit/831cf708a19418e60a212aea66b2456e17556f9a))
* **trans:** French typography puts a no-break space before ; ! ? and : ([cb3177c](https://github.com/RSickenberg/polaris/commit/cb3177c3fd2aae18b9d5ed2e3848cf1dc445d81f))
* **trans:** no space before the question mark in return.help ([d0cf1ab](https://github.com/RSickenberg/polaris/commit/d0cf1abec5ed3dd31dd346c88b7a62c7056b0cc7))

## [0.5.0](https://github.com/RSickenberg/polaris/compare/v0.4.0...v0.5.0) (2026-11-09)

### Features

* add a debug page for dev and nightly builds ([b99403f](https://github.com/RSickenberg/polaris/commit/b99403fbbd965b6359f763e5e40d9bcbd8b8bbba))
* **dashboard:** rebuild today's comparison live when the midnight snapshot is missing ([e00106a](https://github.com/RSickenberg/polaris/commit/e00106af240f287b8885c562c831207ef6be40c4))
* **dashboard:** show the comparison gap as a coloured pill ([473b37b](https://github.com/RSickenberg/polaris/commit/473b37bca1c82abfa6e99efb86c020fb4f8354a6))
* **fetching:** optionally wake the car at the last scheduled check ([4519a0d](https://github.com/RSickenberg/polaris/commit/4519a0d1d6e86093fd6569c427854918a6d9b8e8))
* filter the tables of the debug page ([b0d5b8b](https://github.com/RSickenberg/polaris/commit/b0d5b8b26acc8e7807a7c62ccbf1e0be060fc8a4))
* round the comparison tables and tint the version badge by build ([075710b](https://github.com/RSickenberg/polaris/commit/075710b94e96112c111ee89c38a91ceb5c24cf5e))
* show the running version in the sidebar ([db38da4](https://github.com/RSickenberg/polaris/commit/db38da4b84ed151c8ad205dc983698127fd985dc))
* **vehicle:** allow a single vehicle on a self-hosted Polaris ([ffbddd8](https://github.com/RSickenberg/polaris/commit/ffbddd8675bbfe8dec293a64488de075a5f6a4e8))

### Bug Fixes

* let today's comparison fall back on the latest earlier snapshot ([d3abc5f](https://github.com/RSickenberg/polaris/commit/d3abc5f019566901ed9452907674e8730bf115c7))
* make the published image start with the documented setup ([c943417](https://github.com/RSickenberg/polaris/commit/c94341718a15a5fef24daa624175d8e2648c083c))
* **shared:** mark the heartbeat tick with an interface, not a Fetching import ([4d9bc6a](https://github.com/RSickenberg/polaris/commit/4d9bc6aad6d2981799468a891c2cbc94714df8ac))
* **shared:** send the worker heartbeat for custom DSNs only, one monitor per instance ([a4f0042](https://github.com/RSickenberg/polaris/commit/a4f0042549f7538c66c3773552775fc7c22788b4))

## [0.4.0](https://github.com/RSickenberg/polaris/compare/v0.3.1...v0.4.0) (2026-11-09)

### Features

* **shared:** report the worker scheduler ticks to Sentry Crons ([94d3ade](https://github.com/RSickenberg/polaris/commit/94d3ade917be91b575ab3665b61292ae401339b5))

## [0.3.1](https://github.com/RSickenberg/polaris/compare/v0.3.0...v0.3.1) (2026-11-09)

## [0.3.0](https://github.com/RSickenberg/polaris/compare/v0.2.0...v0.3.0) (2026-11-09)

### Features

* **ui:** bold the figures of the KPI cards ([42ba3b3](https://github.com/RSickenberg/polaris/commit/42ba3b325c78c8bb4d948013db9164106ce09705))
* **ui:** bold the figures of the risk message ([3fa83be](https://github.com/RSickenberg/polaris/commit/3fa83be4517bf1dc21dc36f0b17d38f228cd8e4f))
* **ui:** help of the dashboard cards written for a reader, not a spec ([3a9fcd4](https://github.com/RSickenberg/polaris/commit/3a9fcd47b78e240fd74d71771cd22d9b85fdf548))
* **ui:** main figures first, one look for headers and tones, Swiss figures ([9b0f09d](https://github.com/RSickenberg/polaris/commit/9b0f09d79cedbd5d33e441503be447d1ff369920))
* **ui:** the risk message in the colour of its title, the tick in the risk colour again ([19349f1](https://github.com/RSickenberg/polaris/commit/19349f1e7a5404c7e2b226c5a5aac13c8516a041))

### Bug Fixes

* **i18n:** French pace units with spaces around the slash (km / jour) ([2dfe718](https://github.com/RSickenberg/polaris/commit/2dfe7182ab926bb82ce1261b02af7708403ab6b6))
* **i18n:** one word per thing, next steps in errors, Swiss French typography ([ad1c184](https://github.com/RSickenberg/polaris/commit/ad1c18490ed542b5a1182ef22e988dc4094e07f3))

### Reverts

* Revert "feat(ui): bold the figures of the KPI cards" ([2724e8d](https://github.com/RSickenberg/polaris/commit/2724e8d944e8c92e9b1c7d69c0bc3ae2594595f8))

## [0.2.0](https://github.com/RSickenberg/polaris/compare/v0.1.0...v0.2.0) (2026-11-08)

### Features

* add optional error reporting to Sentry ([b78e00a](https://github.com/RSickenberg/polaris/commit/b78e00ab4efddff6f551a18c9dd460e97096b2a2))
* **dashboard:** compare the last days with the daily predictions ([ff92a0e](https://github.com/RSickenberg/polaris/commit/ff92a0e6e47fb2d4ebc0330fd6839ce6ce7d51bd)), closes [#107](https://github.com/RSickenberg/polaris/issues/107)
* **dashboard:** refresh the figures after a fetch and align the return card ([89ed294](https://github.com/RSickenberg/polaris/commit/89ed2940c52ac80c141673d523c7bfd36475666a))
* **fixtures:** seed the daily snapshots of the running leases ([b01ca19](https://github.com/RSickenberg/polaris/commit/b01ca1916b6aedbe779d96aed1f737841b160281))
* **lease:** mark the leased car as returned to the bank ([7820938](https://github.com/RSickenberg/polaris/commit/782093822af249daa95b1b510c69bc6bbd02f83d)), closes [#49](https://github.com/RSickenberg/polaris/issues/49)
* **lease:** polish the return card, mark returned vehicles, break toast lines ([3f48141](https://github.com/RSickenberg/polaris/commit/3f4814131dcfee976908c7e469200b2b980a940c))
* **lease:** run daily jobs at the owner's midnight and store the pace ([7c026f8](https://github.com/RSickenberg/polaris/commit/7c026f8882373cdcd596b91c77ed34fee1beebcc)), references [#107](https://github.com/RSickenberg/polaris/issues/107)
* **lease:** save a daily projection snapshot for projected-versus-actual charts ([bcb8af5](https://github.com/RSickenberg/polaris/commit/bcb8af58919dc58f7f3bf9d15f3161e4e2785ce9))
* **vehicle:** save and import the data of a vehicle ([cc65cf7](https://github.com/RSickenberg/polaris/commit/cc65cf7f6b601d51edd9391dfb8dae9ede46be0e))

### Bug Fixes

* **dashboard:** make the comparison panels shorter and easier to read ([df03de4](https://github.com/RSickenberg/polaris/commit/df03de47d0a26f3d2a3bca2d7ea43a150bbf6276))
* **dashboard:** no hover colour on the comparison header, reword its texts ([e6d1f98](https://github.com/RSickenberg/polaris/commit/e6d1f98acdb42e903dfdf75020d0a15c175d6110))
* leave stateless requests alone when binding the reporting user ([4487a98](https://github.com/RSickenberg/polaris/commit/4487a9874884ac64859322946adc4347759ea963))
* **security:** enhanced the security for a bit ([0f8c84e](https://github.com/RSickenberg/polaris/commit/0f8c84ee078b018bac1573934ae2fac71c57165d))
* **vehicle:** refuse a bad date with a clear message, wrap long lines ([4adcbff](https://github.com/RSickenberg/polaris/commit/4adcbffa7ceaa33f2087df553ad45a7425e21a64))
* **vehicle:** show the file field and give the import button an icon ([e3a524f](https://github.com/RSickenberg/polaris/commit/e3a524f52f586f1270c42696135855bdb2b60423))

## 0.1.0 (2026-10-31)

### Features

* **account:** add polaris:user:create ([c95f50e](https://github.com/RSickenberg/polaris/commit/c95f50e0f70090fd48e32a7b2ec28f311b5fa479))
* **account:** add the user and the form login ([b37e85f](https://github.com/RSickenberg/polaris/commit/b37e85f86c5bc1335385a070d585c8ef9939c661))
* **account:** add the user menu and the settings page ([b30ef50](https://github.com/RSickenberg/polaris/commit/b30ef50ee82f77020e74998b3f0adb9e82091597))
* **account:** reset a forgotten password by email ([7909f5f](https://github.com/RSickenberg/polaris/commit/7909f5f8840001782dab331472221d779e4ad2aa))
* add the Docker development environment ([#41](https://github.com/RSickenberg/polaris/issues/41)) ([c146c48](https://github.com/RSickenberg/polaris/commit/c146c48ceec2e945705544f49dbed7d3716abe7e))
* add the Symfony 8.1 application skeleton ([#37](https://github.com/RSickenberg/polaris/issues/37)) ([c17eb6a](https://github.com/RSickenberg/polaris/commit/c17eb6a8d35a900f6b574e8dc71cdbc9d180e2b5)), references [#9](https://github.com/RSickenberg/polaris/issues/9) [#39](https://github.com/RSickenberg/polaris/issues/39)
* **alert:** detect risk level changes and tell an extension point ([151d140](https://github.com/RSickenberg/polaris/commit/151d1401c7e6322f649f668c1615233ac373619f)), references [#29](https://github.com/RSickenberg/polaris/issues/29)
* **dashboard:** add the mileage chart ([6b82fa1](https://github.com/RSickenberg/polaris/commit/6b82fa1ce5b51ac32dc9f6a3db9a27eda6b41d49)), closes [#22](https://github.com/RSickenberg/polaris/issues/22)
* **dashboard:** add zoom presets to the mileage chart ([4be0126](https://github.com/RSickenberg/polaris/commit/4be0126b56a1fa9d7e06b5337b893ac9edb44b68))
* **dashboard:** align the refresh button with the title, top right ([7155b65](https://github.com/RSickenberg/polaris/commit/7155b6550b050408ee16d05e8215a18f0c5bcb89))
* **dashboard:** color the allowance bar by risk level and outline the tick ([5ef5d5b](https://github.com/RSickenberg/polaris/commit/5ef5d5b09e15299bcded9e6877ed2d7b5d2dab30))
* **dashboard:** color the chart by risk level and humanize the last reading ([d9254cf](https://github.com/RSickenberg/polaris/commit/d9254cfaa3c09e45de43f5f252fbe7b096275038))
* **dashboard:** color the progress tick by risk level ([adef47c](https://github.com/RSickenberg/polaris/commit/adef47cd66eadae853755d636a97784747b3c11f))
* **dashboard:** list the vehicles of the user on the landing page ([a97cd82](https://github.com/RSickenberg/polaris/commit/a97cd821f7a8df3c957b84704915927f8b6f3b49))
* **dashboard:** put the refresh button at the top; docs: compact AGENTS.md ([87a5f89](https://github.com/RSickenberg/polaris/commit/87a5f8962021b236ce0bcfd9b93205707e314e5f))
* **dashboard:** randomize the development seed readings ([e99ee09](https://github.com/RSickenberg/polaris/commit/e99ee09cf36da90032fdf08ea2de98beca4d328f))
* **dashboard:** show *** for a chart series without a value at the hovered date ([c7850a7](https://github.com/RSickenberg/polaris/commit/c7850a710dd45f883963c04fa7d9a1947086fde3))
* **dashboard:** show the even pace of the allowance beside the remaining budget ([f563447](https://github.com/RSickenberg/polaris/commit/f5634470398ca9ee8647881d79f6acdecc74dac7))
* **dashboard:** show the paces as cards, tighten the texts and tint the empty states blue ([ec1e852](https://github.com/RSickenberg/polaris/commit/ec1e852715dc7eae153e98104a468609125f7619))
* **dashboard:** show the three paces as a table instead of badges ([24ac528](https://github.com/RSickenberg/polaris/commit/24ac528197fdd8870fb0b4a50013112bddf9a8dd))
* **dashboard:** show what you drive at your current pace beside the budget and the even pace ([04337a0](https://github.com/RSickenberg/polaris/commit/04337a027a5c1b5322e942bb9e1f479f7625cb2f))
* **dashboard:** show where a vehicle stands with reusable KPI components ([2238195](https://github.com/RSickenberg/polaris/commit/223819500d6b46ed2cdd4292f21a0ea3705d9099))
* **dashboard:** tint the over-the-allowance alert red ([db0073d](https://github.com/RSickenberg/polaris/commit/db0073d617d563c881f74d893c3ae1cb387e0aec))
* **dev:** add a development seed database (make seed) ([a7085e8](https://github.com/RSickenberg/polaris/commit/a7085e8a5d52c1a40834c8a4e288516652d6dfb3))
* **dev:** added web-profiler-bundle ([edac533](https://github.com/RSickenberg/polaris/commit/edac5334855c6cd08b350c3a3020c80fd1b38b6f))
* **dev:** print the vehicle URLs after make seed ([f891402](https://github.com/RSickenberg/polaris/commit/f891402a6d026fee0d08be1f3bc42c24e6f11895))
* **extension:** accept the URL of the public key as an alternative to a directory ([f6c7693](https://github.com/RSickenberg/polaris/commit/f6c7693bec63cdd153c5565698c8331f5269acf3))
* **fetching:** delete manual refreshes older than a day ([da9c260](https://github.com/RSickenberg/polaris/commit/da9c2601fc56903cbab1d986b763b913af4e92ad))
* **fetching:** delete old slot runs after a successful read ([6674119](https://github.com/RSickenberg/polaris/commit/667411974bcd3e601430c3638d61b69b4438ceea))
* **fetching:** fetch the odometer on scheduled slots without waking the car ([219d08b](https://github.com/RSickenberg/polaris/commit/219d08b908b34b7f16a5a1dd8e6dbb46cb29e0d4)), closes [#27](https://github.com/RSickenberg/polaris/issues/27)
* **fetching:** offer the wake for an offline car and record what happened ([18d88ae](https://github.com/RSickenberg/polaris/commit/18d88ae53ffffe3810b479e6a06f6a36785e1152))
* **fetching:** refresh the odometer manually, at most once per hour ([b3670b2](https://github.com/RSickenberg/polaris/commit/b3670b2d9f071474f74a43cab8ea9c7d4a2c2718))
* **fetching:** show the next slot and whether the default is in use ([ccc066c](https://github.com/RSickenberg/polaris/commit/ccc066c0de5af26def3a816eabaef977a53b2391))
* **fetching:** spend the hourly refresh limit on the billed read, not on the click ([9d075e7](https://github.com/RSickenberg/polaris/commit/9d075e71162ca83fa7560ddd1854797f00e460d5))
* **fetching:** wake the car on manual refresh, with confirmation and a daily cap ([4e76a94](https://github.com/RSickenberg/polaris/commit/4e76a94bc8859cf7399078bd6a91ca927d418c3b)), closes [#32](https://github.com/RSickenberg/polaris/issues/32)
* identify vehicles and lease contracts with ULIDs ([fb725cb](https://github.com/RSickenberg/polaris/commit/fb725cb5b64e9a1ad3da27ef3966549518994953))
* **lease:** add the Draft lease status ([3fcd93d](https://github.com/RSickenberg/polaris/commit/3fcd93d82bfa6b7b7818dd61738bb9e3a054e2b9))
* **lease:** add the lease term, allowance and tolerance ([56ede91](https://github.com/RSickenberg/polaris/commit/56ede9190aef5ffec1ce917a80cff8e046346a0f))
* **lease:** add the LeaseContract entity and its input model ([ca255ea](https://github.com/RSickenberg/polaris/commit/ca255ea62e8ef70c8cd87b95f62968b10d3dc29b)), references [#18](https://github.com/RSickenberg/polaris/issues/18)
* **lease:** add the ProjectionCalculator ([e1f9cd0](https://github.com/RSickenberg/polaris/commit/e1f9cd0a36d84ff4b20105e9529aa9e3efb9629f)), references [#14](https://github.com/RSickenberg/polaris/issues/14)
* **lease:** add the vehicle and lease_contract migration ([98c64be](https://github.com/RSickenberg/polaris/commit/98c64be558617062b944c4a3bef91d7ad6d23b63))
* **lease:** compute remaining budgets, risk levels and excess cost ([e4bd34e](https://github.com/RSickenberg/polaris/commit/e4bd34e95e5c3117fb92eb4210b4bba31f4936cf)), closes [#17](https://github.com/RSickenberg/polaris/issues/17)
* **lease:** edit lease terms in settings ([d372695](https://github.com/RSickenberg/polaris/commit/d372695be5850284427dd42c663f1b55cf87ff98)), closes [#18](https://github.com/RSickenberg/polaris/issues/18), references [#21](https://github.com/RSickenberg/polaris/issues/21)
* **lease:** wire the recent pace weight of the ProjectionCalculator ([d35a9ca](https://github.com/RSickenberg/polaris/commit/d35a9cac919823ec2e6deadf05be5f582ef5e6f8)), references [#14](https://github.com/RSickenberg/polaris/issues/14)
* **reading:** add manual odometer entry and history ([79fa902](https://github.com/RSickenberg/polaris/commit/79fa902e83c7f8c76188ae1423118e199bc530aa)), closes [#16](https://github.com/RSickenberg/polaris/issues/16), references [#21](https://github.com/RSickenberg/polaris/issues/21)
* **reading:** enter the reading date in the format of the user locale ([f963201](https://github.com/RSickenberg/polaris/commit/f963201ec81a5a8dc503e5940e03b6ea99e6fa1f))
* **reading:** keep each live vehicle_data answer, without location, for later use ([be0bad6](https://github.com/RSickenberg/polaris/commit/be0bad6fa43c33d2a22616c3ca48e375296d26fd))
* **reading:** keep the projection going when the car has not moved ([d87f694](https://github.com/RSickenberg/polaris/commit/d87f69498b3f986d2f44c6c64b5d093b8065b1ad))
* **reading:** record an odometer value read from the car only when it changed ([566ec2c](https://github.com/RSickenberg/polaris/commit/566ec2c3324c8a0c48980bca0c734e9e91a4817a))
* **shared:** add DistanceDelta and OdometerSample ([0726de6](https://github.com/RSickenberg/polaris/commit/0726de6508fef36a86678140cc5b820eef2028da)), references [#14](https://github.com/RSickenberg/polaris/issues/14)
* **shared:** add the Distance, Money and Currency value objects ([6fdb5dc](https://github.com/RSickenberg/polaris/commit/6fdb5dc968b60c694d8c6657f827d1571fc25e09))
* **shared:** set up English and French translations ([ebd5f20](https://github.com/RSickenberg/polaris/commit/ebd5f202bb90303fe0a8b47c03c127bfc488738a)), closes [#40](https://github.com/RSickenberg/polaris/issues/40), references [#21](https://github.com/RSickenberg/polaris/issues/21)
* **shared:** show flash messages and refresh results as toasts ([98e160d](https://github.com/RSickenberg/polaris/commit/98e160db23c789d53b38df4b2fdc27ccc8efafcd))
* **shared:** theme checkbox widgets with the kit Checkbox ([ca8acb2](https://github.com/RSickenberg/polaris/commit/ca8acb2a7338e1b7dd47eb49ea01de45d7dea7a5))
* **shared:** toasts at the top right with success, warning, info and danger variants ([aad0ab7](https://github.com/RSickenberg/polaris/commit/aad0ab7446a2d2d191b42778e1220625cee1bf0a))
* **tesla:** add polaris:tesla:debug:fetch to print a redacted vehicle answer ([c08bc4a](https://github.com/RSickenberg/polaris/commit/c08bc4a75ebedbc7433dd3e9f757a9d642d55e42))
* **tesla:** add polaris:tesla:token:refresh to refresh the token by hand ([2523ea7](https://github.com/RSickenberg/polaris/commit/2523ea7e5f11b744055f566b99ba211087088240))
* **tesla:** add the Fleet API regions and the app domain ([c060162](https://github.com/RSickenberg/polaris/commit/c0601629083ba57bea85839a57b69f2265e3821d))
* **tesla:** ask for the client ID, domain and regions in polaris:tesla:configure ([3c5f06e](https://github.com/RSickenberg/polaris/commit/3c5f06e68980e4a4605cbce873f67b70d0dabcec))
* **tesla:** build the Tesla Fleet API vehicle client and the odometer read flow ([2467ddc](https://github.com/RSickenberg/polaris/commit/2467ddce075982ef1b8fc01000c1021bfb40d9a4))
* **tesla:** check that the public key is served on the app domain ([3d9b178](https://github.com/RSickenberg/polaris/commit/3d9b178d564c7378cfbd4ea3335d7cc2958bbe43))
* **tesla:** connect Tesla with OAuth and rotate tokens safely ([2535337](https://github.com/RSickenberg/polaris/commit/253533777bba9577265e69d9521bd1b444499562)), closes [#25](https://github.com/RSickenberg/polaris/issues/25)
* **tesla:** edit the app credentials in the settings ([1022bfb](https://github.com/RSickenberg/polaris/commit/1022bfb5444a3e67040a4d8b767484421bd59b39))
* **tesla:** explain how tokens are stored, with links to the source ([448a087](https://github.com/RSickenberg/polaris/commit/448a0874e06b7ca6e420e26b4b592194f2a965f5))
* **tesla:** generate the key pair and serve the public key ([33a52a3](https://github.com/RSickenberg/polaris/commit/33a52a37060c4775ab2caa2026272d6366a393fb))
* **tesla:** import an existing private key instead of generating one ([5f75298](https://github.com/RSickenberg/polaris/commit/5f75298c6db85347e2f08c2192cf499a4a96d454))
* **tesla:** keep the vehicle_data answers by default ([9b8a972](https://github.com/RSickenberg/polaris/commit/9b8a972ade3d89e3f79aa9b167210cecdb396582))
* **tesla:** let the user allow keeping the vehicle_data answers ([7467229](https://github.com/RSickenberg/polaris/commit/746722969d7d20e78b37a54bf688a3d08710de1a))
* **tesla:** register the app with the Fleet API in each enabled region ([d0192d1](https://github.com/RSickenberg/polaris/commit/d0192d19d83fcec2d1578f48e193922eb4993990))
* **tesla:** show dots in the secret field when a secret is stored ([147c4e6](https://github.com/RSickenberg/polaris/commit/147c4e60bfaf812a93cd0dbe8fd2eb27967a3ffb))
* **tesla:** show the token storage card last on the settings and with the consent ([09c2656](https://github.com/RSickenberg/polaris/commit/09c2656854386e24e8a77f1b508f5698ebf7f7ad))
* **tesla:** store the app credentials and configure them from the console ([1657132](https://github.com/RSickenberg/polaris/commit/16571326ec0cfc8c348cb23673d2ef5dddcd00f8))
* **ui:** add the app shell with sidebar, dark mode and language switcher ([63d728b](https://github.com/RSickenberg/polaris/commit/63d728b2535da3bc8ffa317f244f070f8ff4a780))
* **ui:** add the Shadcn kit styles, components and Lucide icons ([782cd7b](https://github.com/RSickenberg/polaris/commit/782cd7b2b044c032f1026c3a19f83ab372507310))
* **ui:** link to the vehicle list from the sidebar ([3419e97](https://github.com/RSickenberg/polaris/commit/3419e97740cfb0e40e3cda129791fb655d75f084))
* **ui:** mark required labels with a red asterisk ([341be6b](https://github.com/RSickenberg/polaris/commit/341be6b90324b197303b322a5cbb9fa640c83063))
* **ui:** put the import button at the top of the home page ([0994b29](https://github.com/RSickenberg/polaris/commit/0994b29af39dc9fcd63fb5ebf5c278c74b48dc1c))
* **ui:** restyle forms and tables with the Shadcn kit ([7ced5f5](https://github.com/RSickenberg/polaris/commit/7ced5f562d2ed9f4dacdf43490627829b029bc86))
* **ui:** separate the vehicle list link from the vehicle links ([2d8f431](https://github.com/RSickenberg/polaris/commit/2d8f4313887c94d48b9620300dfa7c4fcd4400c7))
* **ui:** show success flash messages in green with a check icon ([cedcf2c](https://github.com/RSickenberg/polaris/commit/cedcf2cfac43d4c03f52eef76b5fcc51d1d79fb3))
* **ui:** write page titles as 'Title | vehicle' with the vehicle name muted ([ee5a5c6](https://github.com/RSickenberg/polaris/commit/ee5a5c6caa5c96b5b38d511d1ad00b8a2ceeb6f6))
* **vehicle:** add polaris:vehicle:add to create a vehicle from its VIN ([e86288b](https://github.com/RSickenberg/polaris/commit/e86288b2aacbc64cbcc30508ed57ed17464b059d))
* **vehicle:** add the Vehicle entity and the Vin value object ([d772a22](https://github.com/RSickenberg/polaris/commit/d772a22d94c583c85215b6380d7a3df67bb0b2c6))
* **vehicle:** import the vehicles of the Tesla account from the console and the UI ([10eba1d](https://github.com/RSickenberg/polaris/commit/10eba1d93b20ad84fdb1d8dbe6159fc07ba7fa05))
* **vehicle:** only the owner can reach a vehicle ([2b3c300](https://github.com/RSickenberg/polaris/commit/2b3c300c1b6d21355a219c62f763b72664d0e2c9))

### Bug Fixes

* **dashboard:** fixed some fonts, removed monospaced values and added light font instead ([b1d7584](https://github.com/RSickenberg/polaris/commit/b1d75845976e439f25baa66d84c28fe0fea12539))
* **dashboard:** keep the allowance last in the chart tooltip ([d5ccda8](https://github.com/RSickenberg/polaris/commit/d5ccda84179dd2ef50e7d2cdc61906ab9c0cf4f1))
* **dashboard:** leave a chart series out of the tooltip when it has no value ([6f5fdf7](https://github.com/RSickenberg/polaris/commit/6f5fdf7a59b1b2f41723bae81b726f3b691a4378))
* **dashboard:** read the timestamp in the chart date formatter ([569710d](https://github.com/RSickenberg/polaris/commit/569710d5206a195ad9dcdcadaea6e095b93912de))
* **dashboard:** round distances, green ok alert, unclipped chart axis ([4ca8ead](https://github.com/RSickenberg/polaris/commit/4ca8ead18a97af59258706386bda7970c8f4ef0e))
* **dashboard:** say the vehicles are imported from your Tesla account ([5ef9a84](https://github.com/RSickenberg/polaris/commit/5ef9a84c9e8d85038accc63a9f06ced8d6d02a20))
* **dashboard:** separate the thousands of the figures by a regular no-break space ([4ad0d8a](https://github.com/RSickenberg/polaris/commit/4ad0d8a5b2501b4bc3f5799f04aee586465d6b44))
* **dashboard:** show the projection and allowance values on chart hover ([83b51ee](https://github.com/RSickenberg/polaris/commit/83b51ee9a4862dde08ac08192a244f775d3a52ce))
* **fetching:** do not lock the schedule, a killed worker left the lock behind ([8a65c71](https://github.com/RSickenberg/polaris/commit/8a65c71628973fe3b31c081be2bc8ebdd2560309))
* **fetching:** keep one live slot per vehicle, fix the Doctrine order deprecation, explain the driven figure ([d8d5501](https://github.com/RSickenberg/polaris/commit/d8d5501f89f505f450adbcf7d3891044505225f3))
* **fetching:** keep the refresh button disabled while queued and spin its icon ([803ed81](https://github.com/RSickenberg/polaris/commit/803ed81c7ce39f297343c3b0b0bca702872aa15b))
* **fetching:** tick on the minute and keep retries on the hours after the slot ([fc60f9a](https://github.com/RSickenberg/polaris/commit/fc60f9aebf5efab0bc6edb1b70ab197a3385db5d))
* **fetching:** use SortDirection in the wake query, no Doctrine deprecation ([2f44076](https://github.com/RSickenberg/polaris/commit/2f44076c51c0977951125ad82e252b9fbee4a76c))
* **fetching:** wire the manual refresh limiter explicitly, no autowiring deprecation ([4f952ab](https://github.com/RSickenberg/polaris/commit/4f952ab3b23bcf4dd5e724da689f5bc4e6318636))
* **reading:** cap the odometer in metres, not in the entered unit ([bb1ac2b](https://github.com/RSickenberg/polaris/commit/bb1ac2bc617a533871f0e16b7d3a98e05ca6de3a))
* **reading:** name the time zone of the user in the date label ([2695b10](https://github.com/RSickenberg/polaris/commit/2695b10ff36eab3f2449e7e999a3a2d73c3c08e5))
* **reading:** narrow the locale option for PHPStan ([10d378c](https://github.com/RSickenberg/polaris/commit/10d378c6205ed148b47da4f78d6ff42ff135ea0e))
* **reading:** set the date-time precision globally instead of per column ([ce30128](https://github.com/RSickenberg/polaris/commit/ce30128733cff8ea71963c2d3d6a3e781ca6cf07))
* **tesla:** print the whole debug answer by default and use the Response constants ([45e2b42](https://github.com/RSickenberg/polaris/commit/45e2b42f39281e2ef0c72f0d22b6e3464f0708cb))
* **tesla:** read a piped key or secret from the standard input ([fa16ba4](https://github.com/RSickenberg/polaris/commit/fa16ba47649e90ec78bf33d6852863458cc567c6))
* **tesla:** read the live odometer time from the vehicle_state timestamp ([2add6ac](https://github.com/RSickenberg/polaris/commit/2add6accdbd3ac247b72a3f45b45c51753e0dcbe))
* **tesla:** request the openid vehicle_device_data scope for the partner token ([a35e729](https://github.com/RSickenberg/polaris/commit/a35e72986b24183d598e09bc9342860979d18f73))
* **tesla:** restore the throws docblock of TeslaAppSettings::save ([28422ee](https://github.com/RSickenberg/polaris/commit/28422eec88284018161a9a139ecce287ccdc5716))
* **tesla:** send wake_up as JSON, put the wake price on its own line ([208412c](https://github.com/RSickenberg/polaris/commit/208412c915e573ed069106448cdd9a8924abe0c9))
* **tests:** removed 404 errors on test outputs ([e27c687](https://github.com/RSickenberg/polaris/commit/e27c687e65be735e3a6cee1ed619e552d0a94d32))
* **ui:** draw the select chevron instead of the browser arrow ([6398989](https://github.com/RSickenberg/polaris/commit/6398989f949957611bec0dc674dbaf587abf1b7e))
* **ui:** let alert descriptions fill the line on a phone ([9aca1be](https://github.com/RSickenberg/polaris/commit/9aca1befa1e0e075d325166fad72351c3b1edaa7))
* **ui:** make the dark toast backgrounds opaque ([f857840](https://github.com/RSickenberg/polaris/commit/f8578401fd2743a16d3bdc418bf4746981d9d260))
* **ui:** make the disconnect button a block on a phone ([0a99612](https://github.com/RSickenberg/polaris/commit/0a996127f32b9ecde3d3e0b4363bc48ff68ec2af))
* **ui:** mark the current settings page in the account menu, full-width settings ([b2e6f78](https://github.com/RSickenberg/polaris/commit/b2e6f785256bdd1cb97689111fea728fbccfec31))
* **ui:** start the Tesla authorization without Turbo and polish the layout ([c7dbca8](https://github.com/RSickenberg/polaris/commit/c7dbca8863b4542843cfcd49527107ea3474d357))

### Reverts

* **reading:** back to the datetime-local input for the reading date ([87fb0d1](https://github.com/RSickenberg/polaris/commit/87fb0d181e1b88ebf380d15865345e0098fd8c46))
