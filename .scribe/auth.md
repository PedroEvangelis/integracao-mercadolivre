# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_AUTH_KEY}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Two token types: <b>thirdParty</b> (fixed token from admin) or <b>session</b> (Sanctum from login)
