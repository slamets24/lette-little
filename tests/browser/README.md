# Authentication browser regression

Run `node tests/browser/auth-errors.mjs` against a local test server (`QA_BASE`, default `http://127.0.0.1:8853`). Install Playwright separately or set `PLAYWRIGHT_PATH` to its package directory; `CHROME_PATH` may point to a Chromium executable. Screenshots are written to `reports/auth-errors`.

Use an isolated test database with a customer `qa52.customer@example.test` and a confirmed two-factor user `qa52.otp@example.test`, both using the password `Password123!x`. Configure the OTP user with any valid two-factor secret for which `000000` is invalid. Never use real accounts or production data.
