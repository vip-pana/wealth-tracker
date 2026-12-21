# Changelog

## [1.13.3](https://github.com/vip-pana/wealth-tracker/compare/v1.13.2...v1.13.3) (2026-12-21)


### Bug Fixes

* **prices:** carry crypto held without a wallet address into the new month ([#134](https://github.com/vip-pana/wealth-tracker/issues/134)) ([9492cf1](https://github.com/vip-pana/wealth-tracker/commit/9492cf1412d865d56daee5f5ace0430caa01b56b))

## [1.13.2](https://github.com/vip-pana/wealth-tracker/compare/v1.13.1...v1.13.2) (2026-12-07)


### Bug Fixes

* **prices:** carry wallet assets into the new month without rewriting past ones ([#132](https://github.com/vip-pana/wealth-tracker/issues/132)) ([b2b1b6e](https://github.com/vip-pana/wealth-tracker/commit/b2b1b6e9614d6054b751e26a44ec5c8169dc0a9c))

## [1.13.1](https://github.com/vip-pana/wealth-tracker/compare/v1.13.0...v1.13.1) (2026-12-07)


### Bug Fixes

* **scalable:** point the CLI at its config under HOME, not FrankenPHP's /config ([#130](https://github.com/vip-pana/wealth-tracker/issues/130)) ([0852160](https://github.com/vip-pana/wealth-tracker/commit/08521603e64cbbe3628a3483b6df402fbb8336ef))

## [1.13.0](https://github.com/vip-pana/wealth-tracker/compare/v1.12.0...v1.13.0) (2026-11-02)


### Features

* **ui:** replace the app logo with the new "W line" mark ([#124](https://github.com/vip-pana/wealth-tracker/issues/124)) ([ff5c9bb](https://github.com/vip-pana/wealth-tracker/commit/ff5c9bbbc11d867b89097e8efd4990468ed06d1d))


### Chores

* **deploy:** add health-tracker to the deploy wrapper whitelist ([#122](https://github.com/vip-pana/wealth-tracker/issues/122)) ([db61a6c](https://github.com/vip-pana/wealth-tracker/commit/db61a6ca59f5e1ce3a237bc21d36107788b09705))

## [1.12.0](https://github.com/vip-pana/wealth-tracker/compare/v1.11.0...v1.12.0) (2026-10-30)


### Features

* **security:** phase 1 hardening before any internet exposure ([#116](https://github.com/vip-pana/wealth-tracker/issues/116)) ([c59b5f2](https://github.com/vip-pana/wealth-tracker/commit/c59b5f249068dbcc82ff7343d3546e711d7e48ad))


### Bug Fixes

* **advisor,dev:** stop the filter deleting its own compliance, and make a clean install work ([#121](https://github.com/vip-pana/wealth-tracker/issues/121)) ([25699fc](https://github.com/vip-pana/wealth-tracker/commit/25699fce9cb3244117925eafb8d4ad3cec120b29))

## [1.11.0](https://github.com/vip-pana/wealth-tracker/compare/v1.10.1...v1.11.0) (2026-10-21)


### Features

* **dashboard:** open the timeline on the weekly view ([#115](https://github.com/vip-pana/wealth-tracker/issues/115)) ([678dd4a](https://github.com/vip-pana/wealth-tracker/commit/678dd4a0765dcae9738365adf53040a98298f9af))

## [1.10.1](https://github.com/vip-pana/wealth-tracker/compare/v1.10.0...v1.10.1) (2026-10-14)


### Bug Fixes

* **banking:** keep accounts, links and history on reconnect ([#113](https://github.com/vip-pana/wealth-tracker/issues/113)) ([49475fb](https://github.com/vip-pana/wealth-tracker/commit/49475fb29a42aa0ccf5139841b0b25534d468a32))

## [1.10.0](https://github.com/vip-pana/wealth-tracker/compare/v1.9.5...v1.10.0) (2026-10-01)


### Features

* **dashboard:** add day-by-day and week-by-week views ([#107](https://github.com/vip-pana/wealth-tracker/issues/107)) ([6ea6816](https://github.com/vip-pana/wealth-tracker/commit/6ea6816aa88d28ee1ebf209dec0b5683b2c1c2ed))

## [1.9.5](https://github.com/vip-pana/wealth-tracker/compare/v1.9.4...v1.9.5) (2026-09-29)


### Chores

* **deps:** bump the composer-minor group with 6 updates ([#103](https://github.com/vip-pana/wealth-tracker/issues/103)) ([14f69a1](https://github.com/vip-pana/wealth-tracker/commit/14f69a17ac51d361557e04c8d6c833a411613558))
* **deps:** bump the npm-minor group with 4 updates ([#104](https://github.com/vip-pana/wealth-tracker/issues/104)) ([c3e4b9c](https://github.com/vip-pana/wealth-tracker/commit/c3e4b9c8ac8286b2fe9a61a9c7add86d21affae7))
* **deps:** bump vitest from 4.1.10 to 5.0.2 ([#105](https://github.com/vip-pana/wealth-tracker/issues/105)) ([135eced](https://github.com/vip-pana/wealth-tracker/commit/135eced6511355d3c051518b7aeb218fa244a3bc))

## [1.9.4](https://github.com/vip-pana/wealth-tracker/compare/v1.9.3...v1.9.4) (2026-09-22)


### Chores

* **ci:** bump tailscale/github-action from 3 to 4 ([#85](https://github.com/vip-pana/wealth-tracker/issues/85)) ([24c18a2](https://github.com/vip-pana/wealth-tracker/commit/24c18a241f89495e4071c00694ffed6c01dc190d))

## [1.9.3](https://github.com/vip-pana/wealth-tracker/compare/v1.9.2...v1.9.3) (2026-09-22)


### Chores

* **ci:** bump docker/setup-buildx-action from 3 to 4 ([#86](https://github.com/vip-pana/wealth-tracker/issues/86)) ([5b4d7d6](https://github.com/vip-pana/wealth-tracker/commit/5b4d7d64adf9a8cab6ff10d2f415f6dbc9ceab62))

## [1.9.2](https://github.com/vip-pana/wealth-tracker/compare/v1.9.1...v1.9.2) (2026-09-22)


### Chores

* **ci:** bump docker/build-push-action from 6 to 7 ([#84](https://github.com/vip-pana/wealth-tracker/issues/84)) ([fb71d09](https://github.com/vip-pana/wealth-tracker/commit/fb71d09389d4399b97d54ddd7f02ddb955a88ad1))

## [1.9.1](https://github.com/vip-pana/wealth-tracker/compare/v1.9.0...v1.9.1) (2026-09-22)


### Chores

* **ci:** bump docker/login-action from 3 to 4 ([#83](https://github.com/vip-pana/wealth-tracker/issues/83)) ([23c32a5](https://github.com/vip-pana/wealth-tracker/commit/23c32a58379fbc71bd98da05b36006b6712c1022))
* **deps:** bump the composer-minor group, with the cast Rector 2.6 now flags ([#99](https://github.com/vip-pana/wealth-tracker/issues/99)) ([8bbe51d](https://github.com/vip-pana/wealth-tracker/commit/8bbe51d58fae1661e3b13943c5ccdadbdd0b3ef5))
* **deps:** bump the npm-minor group across 1 directory with 21 updates ([#95](https://github.com/vip-pana/wealth-tracker/issues/95)) ([9cc5271](https://github.com/vip-pana/wealth-tracker/commit/9cc5271a4cc5905e7fb659fac567f0d682f7337b))

## [1.9.0](https://github.com/vip-pana/wealth-tracker/compare/v1.8.2...v1.9.0) (2026-09-22)


### Features

* **pwa:** make the app installable on the phone home screen ([#96](https://github.com/vip-pana/wealth-tracker/issues/96)) ([e148736](https://github.com/vip-pana/wealth-tracker/commit/e1487360bb1c010a0024006ba3fcd9c3af5d1c6a))

## [1.8.2](https://github.com/vip-pana/wealth-tracker/compare/v1.8.1...v1.8.2) (2026-08-10)


### Chores

* **deploy:** take the app as an argument in the deploy wrapper ([#81](https://github.com/vip-pana/wealth-tracker/issues/81)) ([34c2ecf](https://github.com/vip-pana/wealth-tracker/commit/34c2ecfdd76141c3e144dc35608f9d062484dc2c))

## [1.8.1](https://github.com/vip-pana/wealth-tracker/compare/v1.8.0...v1.8.1) (2026-08-10)


### Bug Fixes

* **deploy:** do not depend on the working directory the deploy arrives in ([#80](https://github.com/vip-pana/wealth-tracker/issues/80)) ([94b1172](https://github.com/vip-pana/wealth-tracker/commit/94b1172a93e94e935f343a3e4252fb6464849a40))
* **deploy:** drop the ssh option tailscale ssh does not accept ([#78](https://github.com/vip-pana/wealth-tracker/issues/78)) ([394fa08](https://github.com/vip-pana/wealth-tracker/commit/394fa08b395f5e56fff3d41b0d554e961af523a3))

## [1.8.0](https://github.com/vip-pana/wealth-tracker/compare/v1.7.0...v1.8.0) (2026-08-10)


### Features

* **deploy:** deploy to the host automatically when a release is published ([#75](https://github.com/vip-pana/wealth-tracker/issues/75)) ([70b2019](https://github.com/vip-pana/wealth-tracker/commit/70b2019c85fe97f5cab71d477ab9278c9355868a))

## [1.7.0](https://github.com/vip-pana/wealth-tracker/compare/v1.6.0...v1.7.0) (2026-08-09)


### Features

* **deploy:** add a deploy script with an env guard and automatic rollback ([#73](https://github.com/vip-pana/wealth-tracker/issues/73)) ([6db2f48](https://github.com/vip-pana/wealth-tracker/commit/6db2f48e5ff4717bc6ef225f45e8591b24f86a15))

## [1.6.0](https://github.com/vip-pana/wealth-tracker/compare/v1.5.0...v1.6.0) (2026-08-09)


### Features

* **deploy:** build the prod image in CI and pull it on the server ([#71](https://github.com/vip-pana/wealth-tracker/issues/71)) ([b5f162b](https://github.com/vip-pana/wealth-tracker/commit/b5f162bbd9d3df329792f0e89b56548983947cb4))

## [1.5.0](https://github.com/vip-pana/wealth-tracker/compare/v1.4.0...v1.5.0) (2026-08-08)


### Features

* **self-hosting:** serve the app over HTTPS via a Tailscale sidecar ([#69](https://github.com/vip-pana/wealth-tracker/issues/69)) ([b5cd1d0](https://github.com/vip-pana/wealth-tracker/commit/b5cd1d0417045e1dd5f453fe5ad8ca17edb0630e))

## [1.4.0](https://github.com/vip-pana/wealth-tracker/compare/v1.3.0...v1.4.0) (2026-08-07)


### Features

* a password, portable encrypted backups, and a runnable prod image ([#65](https://github.com/vip-pana/wealth-tracker/issues/65)) ([70123ea](https://github.com/vip-pana/wealth-tracker/commit/70123ea705311a1b15b2cb7305b1862e93afe2b5))
* **banking:** Linux consent tunnel, host-state key docs, and https behind a TLS proxy ([#68](https://github.com/vip-pana/wealth-tracker/issues/68)) ([1b6dfbb](https://github.com/vip-pana/wealth-tracker/commit/1b6dfbb131998d3341d33ca69aab9b709bbc3be4))
* **mobile:** make the app usable on a phone, and tidy the Bilancio page ([#67](https://github.com/vip-pana/wealth-tracker/issues/67)) ([ba6eb97](https://github.com/vip-pana/wealth-tracker/commit/ba6eb977ab455b54bc4af4efda6c7fe82ddbf4a0))
* **updates:** notify when the deployed build is behind, never self-update ([dbb46a9](https://github.com/vip-pana/wealth-tracker/commit/dbb46a91a508970ddc977c2765a59e7a2864b8a6))


### Bug Fixes

* **deploy:** let the port bind to the Tailscale interface ([47aeef1](https://github.com/vip-pana/wealth-tracker/commit/47aeef117dc13c6dd962facc35c0b3b710b370e0))
* **deploy:** let the Scalable CLI log in inside the prod container ([33e5924](https://github.com/vip-pana/wealth-tracker/commit/33e592436b4cc7d9bf7d4f36880b360b336e59bd))


### Documentation

* **deploy:** the 419 that hides behind a secure cookie ([20a719c](https://github.com/vip-pana/wealth-tracker/commit/20a719c2f3204d30185fba3be15158adadb03099))
* **roadmap:** park one-click update on its security decision ([c8cf3b9](https://github.com/vip-pana/wealth-tracker/commit/c8cf3b97c4223f305398771e76438d00851736bb))


### Chores

* **deps:** bump the npm-minor group with 7 updates ([#63](https://github.com/vip-pana/wealth-tracker/issues/63)) ([b22cccb](https://github.com/vip-pana/wealth-tracker/commit/b22cccbaa01a572c1c21852b2d146da2aaaa4fff))

## [1.3.0](https://github.com/vip-pana/wealth-tracker/compare/v1.2.11...v1.3.0) (2026-08-04)


### Features

* **cashflow:** lead with the metrics, review only the new transactions ([#64](https://github.com/vip-pana/wealth-tracker/issues/64)) ([9a22322](https://github.com/vip-pana/wealth-tracker/commit/9a22322683870123e4e8de7f568ede154a14cda4))
* month-paginated cashflow, Investments merged into Bilancio, carousel insights, profile on the Goal page ([#58](https://github.com/vip-pana/wealth-tracker/issues/58)) ([59747a7](https://github.com/vip-pana/wealth-tracker/commit/59747a76b2b580350e0598cffb960e033edeec80))


### Bug Fixes

* trust the tunnel proxy so the bank-consent flow stays on https ([#61](https://github.com/vip-pana/wealth-tracker/issues/61)) ([47689b7](https://github.com/vip-pana/wealth-tracker/commit/47689b70e68ef87e6b03f01f55a2739c7962356d))


### Chores

* **deps:** bump the composer-minor group with 2 updates ([#56](https://github.com/vip-pana/wealth-tracker/issues/56)) ([2db9a1f](https://github.com/vip-pana/wealth-tracker/commit/2db9a1fdd6efa5b61d9291f9b50159e137731b11))
* **deps:** bump the npm-minor group with 2 updates ([#57](https://github.com/vip-pana/wealth-tracker/issues/57)) ([17f17b6](https://github.com/vip-pana/wealth-tracker/commit/17f17b6ff7e7706babbd50111684defc03dd26b9))
* **pension:** remove the pension fund from the UI ([#60](https://github.com/vip-pana/wealth-tracker/issues/60)) ([38dc3b0](https://github.com/vip-pana/wealth-tracker/commit/38dc3b04192955b9e62935a52dfd835c1b49243c))

## [1.2.11](https://github.com/vip-pana/wealth-tracker/compare/v1.2.10...v1.2.11) (2026-07-26)


### Chores

* **deps:** migrate nunomaduro/larastan to larastan/larastan ([#54](https://github.com/vip-pana/wealth-tracker/issues/54)) ([dd11b83](https://github.com/vip-pana/wealth-tracker/commit/dd11b8342df81db8218229ddd03dd70ebf892d70))

## [1.2.10](https://github.com/vip-pana/wealth-tracker/compare/v1.2.9...v1.2.10) (2026-07-26)


### Chores

* **deps:** bump @vitejs/plugin-react from 5.2.0 to 6.0.4 ([#52](https://github.com/vip-pana/wealth-tracker/issues/52)) ([ca7e52b](https://github.com/vip-pana/wealth-tracker/commit/ca7e52bafcc745931ddc5f69acaad4b6b9434033))
* **deps:** bump laravel-vite-plugin in the npm-minor group ([#51](https://github.com/vip-pana/wealth-tracker/issues/51)) ([a25c515](https://github.com/vip-pana/wealth-tracker/commit/a25c5159c3c63f021e9e8bd729308fc47b6221ee))

## [1.2.9](https://github.com/vip-pana/wealth-tracker/compare/v1.2.8...v1.2.9) (2026-07-26)


### Chores

* **deps:** bump laravel/framework from 12.64.0 to 13.22.0 ([#47](https://github.com/vip-pana/wealth-tracker/issues/47)) ([fc67837](https://github.com/vip-pana/wealth-tracker/commit/fc67837f0eff7eb4e19a97ee54e15e2328dd77c1))
* **deps:** bump the npm-minor group with 3 updates ([#48](https://github.com/vip-pana/wealth-tracker/issues/48)) ([ac40063](https://github.com/vip-pana/wealth-tracker/commit/ac4006389d3604614687683f89bd5b2c69f0390e))
* **deps:** bump vite and laravel-vite-plugin ([#49](https://github.com/vip-pana/wealth-tracker/issues/49)) ([129e14b](https://github.com/vip-pana/wealth-tracker/commit/129e14b988aa97d8ca90baa956db9b2b646c780a))

## [1.2.8](https://github.com/vip-pana/wealth-tracker/compare/v1.2.7...v1.2.8) (2026-07-26)


### Documentation

* record Inertia v3 blank-screen playbook and v3 opportunities ([#45](https://github.com/vip-pana/wealth-tracker/issues/45)) ([51ca3a5](https://github.com/vip-pana/wealth-tracker/commit/51ca3a52e6583e4c7228a83085a56f10073724ec))


### Chores

* **deps:** upgrade Inertia.js to v3 (react + laravel) ([#44](https://github.com/vip-pana/wealth-tracker/issues/44)) ([c459db2](https://github.com/vip-pana/wealth-tracker/commit/c459db2af3db8a0d4184f5f4dd742b3bd908e891))

## [1.2.7](https://github.com/vip-pana/wealth-tracker/compare/v1.2.6...v1.2.7) (2026-07-25)


### Documentation

* add playbook for the Tailwind v4 dialog animation footgun ([#43](https://github.com/vip-pana/wealth-tracker/issues/43)) ([4766d4d](https://github.com/vip-pana/wealth-tracker/commit/4766d4d22e3a31f51c702b7c85e011c4ccd12d54))


### Chores

* **deps:** upgrade to Tailwind CSS v4 ([#41](https://github.com/vip-pana/wealth-tracker/issues/41)) ([bdff481](https://github.com/vip-pana/wealth-tracker/commit/bdff481aa0ddcf4ed45bf46125ed7c6faef884bf))

## [1.2.6](https://github.com/vip-pana/wealth-tracker/compare/v1.2.5...v1.2.6) (2026-07-25)


### Chores

* **deps:** bump @vitejs/plugin-react from 4 to 5 ([#38](https://github.com/vip-pana/wealth-tracker/issues/38)) ([9d4a023](https://github.com/vip-pana/wealth-tracker/commit/9d4a023b003e150aa6305e9132ca0b48a4163e52))
* **deps:** bump laravel/tinker from 2 to 3 ([#40](https://github.com/vip-pana/wealth-tracker/issues/40)) ([22e91d5](https://github.com/vip-pana/wealth-tracker/commit/22e91d58cee44831a1f9c51c1e9c6e4d9af78212))

## [1.2.5](https://github.com/vip-pana/wealth-tracker/compare/v1.2.4...v1.2.5) (2026-07-25)


### Chores

* **deps:** bump @testing-library/jest-dom from 6 to 7 ([#35](https://github.com/vip-pana/wealth-tracker/issues/35)) ([9bb901b](https://github.com/vip-pana/wealth-tracker/commit/9bb901bb52382fe1f630e1926a67c344b46777d7))
* **deps:** bump lucide-react from 0.x to 1 ([#37](https://github.com/vip-pana/wealth-tracker/issues/37)) ([d1b7c40](https://github.com/vip-pana/wealth-tracker/commit/d1b7c40081cf30508e79c4f5fe919656fbc0dd2c))

## [1.2.4](https://github.com/vip-pana/wealth-tracker/compare/v1.2.3...v1.2.4) (2026-07-25)


### Chores

* **deps:** bump @types/node from 25 to 26 ([#32](https://github.com/vip-pana/wealth-tracker/issues/32)) ([3fa2263](https://github.com/vip-pana/wealth-tracker/commit/3fa22632ae0924a52a0357fe472f40072b0e10fe))
* **deps:** bump concurrently from 9 to 10 ([#34](https://github.com/vip-pana/wealth-tracker/issues/34)) ([3b945cb](https://github.com/vip-pana/wealth-tracker/commit/3b945cbdf3139729860f593f6d2efcffd8ef7d63))

## [1.2.3](https://github.com/vip-pana/wealth-tracker/compare/v1.2.2...v1.2.3) (2026-07-25)


### Chores

* **deps:** bump typescript from 5.9.3 to 6.0.3 ([#30](https://github.com/vip-pana/wealth-tracker/issues/30)) ([9a4233b](https://github.com/vip-pana/wealth-tracker/commit/9a4233bf4d957eb6743ae1be10d9d21bae4bd2f5))

## [1.2.2](https://github.com/vip-pana/wealth-tracker/compare/v1.2.1...v1.2.2) (2026-07-25)


### Chores

* **deps:** bump the npm-minor group with 21 updates ([#28](https://github.com/vip-pana/wealth-tracker/issues/28)) ([27d035f](https://github.com/vip-pana/wealth-tracker/commit/27d035f70038347640fe4742e672d6427dc53d61))

## [1.2.1](https://github.com/vip-pana/wealth-tracker/compare/v1.2.0...v1.2.1) (2026-07-25)


### Documentation

* update README for current features and setup ([#24](https://github.com/vip-pana/wealth-tracker/issues/24)) ([fbefe35](https://github.com/vip-pana/wealth-tracker/commit/fbefe35d0014e05940e4bda70b2fd6691e393f39))


### Chores

* **deps:** bump laravel/sail in the composer-minor group ([#25](https://github.com/vip-pana/wealth-tracker/issues/25)) ([b5d26a9](https://github.com/vip-pana/wealth-tracker/commit/b5d26a93687bc78f5cf28cffbb44a3a26c8ffffc))
* include chore and docs in release-please changelog ([#26](https://github.com/vip-pana/wealth-tracker/issues/26)) ([fc3d875](https://github.com/vip-pana/wealth-tracker/commit/fc3d8750985219a904fd3f4e256d6f29e7c1a1ba))
* initial public commit ([b251db5](https://github.com/vip-pana/wealth-tracker/commit/b251db5174c76e7621b5afe1fd3c54b6ce6eef89))

## Changelog

All notable changes to Wealth Tracker are documented here.

This changelog starts fresh from the first public release. Releases are managed
automatically by [release-please](https://github.com/googleapis/release-please)
from [Conventional Commits](https://www.conventionalcommits.org/).
