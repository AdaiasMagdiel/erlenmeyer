# 6. Tests and next steps

[`ErlenClient`](../guides/testing.md) sends requests straight to the application, without a
server. These are the real tests of this tutorial, written with [Pest](https://pestphp.com):

```php
--8<-- "tests/Feature/TutorialAppTest.php"
```

The most valuable one is the last: it proves a user cannot reach someone else's note. Write that
kind of test for every resource that has an owner.

## Before going to production

- Serve only `public/`, over HTTPS. See [Deployment](../guides/deployment.md).
- Add `'secure' => true` to the session cookie.
- Keep `setDebug()` off.
- Limit sign-in attempts, in your web server or in a middleware.
- Go through the [security checklist](../guides/security.md#checklist).

## Ideas to practice

Paginate the list, add a search with `getQueryParam()`, attach a file to a note following
[File uploads](../guides/file-uploads.md), or offer the notes as a
[JSON API](../guides/building-an-api.md).
