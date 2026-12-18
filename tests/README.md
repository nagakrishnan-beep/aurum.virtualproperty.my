# Buyer journey checks

From the repository root, use Node 24 and install test dependencies outside the web root in a disposable checkout.

    npm install --no-save --package-lock=false jsdom@31 @php-wasm/node@3 @php-wasm/universal@3
    node tests/buyer.cjs
    node tests/enquiry.mjs

The DOM test denies autoplay, simulates a stalled script and missing WebGL, checks navigation, pins, three floor plans, BM, a mocked POST, media hashes and video budgets. PHP runs separately with synthetic data in a virtual filesystem.

## Local review on 18 December 2026

- Desktop Chrome and 390 × 844 preview covered film entry, the estate and enquiry preselection. The Aurora plan toolbar and brochure link were rechecked after moving the contact controls.
- macOS Safari showed film playback controls, entered the estate and listed the three homes.
- A 390 px frame with WebGL context creation disabled showed the fallback plan, pins and enquiry form.
- Still needed on hardware: iPhone Low Power Mode, mid-range Android and a browser restarted with acceleration off. Check playback recovery, rotation, all home sections, context loss and form submission.

## Before release

Confirm project fields, map pin, price range, captions and collection consent with the client. Supply analytics IDs if desired. Verify PHP 8.1+ and a writable private directory outside all sites via AURUM_PRIVATE_DIR. Verify a synthetic submission returns 201 and is privately readable by authorised sales staff. Arrange lead retrieval and retention. No email or CRM sync is configured.

Replace assets in place and run python3 tools/version_assets.py. Upload hashed media before HTML, keep old hashes for open sessions and check actual server headers. Deploy only site files, excluding tools, tests, dependencies and Git metadata.
