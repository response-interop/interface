<?php
declare(strict_types=1);

namespace ResponseInterop\Interface;

/**
 * [_ResponseSenderService_][] affords sending the response.
 */
interface ResponseSenderService
{
    /**
     * Sends the entire response, including the status line, headers, and body.
     *
     * - Directives:
     *
     *     - Implementations MAY check to see if the response can be sent; when
     *       doing so, implementations MUST throw a [_ResponseThrowable_][] if
     *       the response cannot be sent.
     *
     *     - If the [_ResponseStruct_][] `$body` is an instance of
     *       [_ResponseBodyHandler_][], implementations MUST call its
     *       `prepareResponse()` method before sending anything.
     *
     *     - Implementations SHOULD use [`header()`][] to send headers, but MAY
     *       use some other mechanism.
     *
     *     - Implementations SHOULD send header fields in lower case, but MAY
     *       send header fields in some other RFC-approved case.
     *
     *     - Implementations MAY "finish" or "close" the request after sending
     *       the response.
     *
     * - Notes:
     *
     *     - **PHP may set headers itself.** [`header()`][] replaces an
     *       earlier header of the same name by default, even one that PHP or
     *       other code queued before sending began. With the default
     *       `session.cache_limiter`, [`session_start()`][] queues
     *       `Cache-Control`, `Expires`, and `Pragma`, plus a `Set-Cookie` when
     *       it issues a new session ID. Sending each field's first value with
     *       replacement, and later values without, lets the response's own
     *       values take the place of those. Sending `set-cookie` without
     *       replacement lets earlier cookies, such as the session cookie,
     *       still go out.
     *
     *     - **PHP adds a charset to a lower-case `text/*` content type that
     *       lacks one.** `content-type: text/plain` goes out as
     *       `Content-type: text/plain;charset=UTF-8`, using the
     *       `default_charset` ini setting, which is also why a lower-case
     *       field name is not always possible. PHP leaves a value with a
     *       lower-case `charset=` alone, but appends its own after `Charset=`.
     *       With no content type set at all, PHP sends
     *       `Content-type: text/html; charset=UTF-8` by default, from
     *       `default_mimetype` and `default_charset`.
     *
     *     - **Send the status line after the headers.** [`header()`][]
     *       changes the status code on seeing some headers: `location` sets a
     *       redirect status, typically 302, unless the status is already 201
     *       or 3xx; `www-authenticate` sets 401. A status line sent after the
     *       headers keeps the response's own status code, so a response that
     *       redirects needs to set its own redirect status.
     *
     *     - **Prefer writing a `string` or `Stringable` body to a resource
     *       over calling [`echo`][], [`print`][], etc.** For example, calling
     *       [`fwrite()`][] with a `php://output` resource does exactly the
     *       same thing as [`echo`][] but also allows specifying the output
     *       destination at call-time, such as when testing. Consider using the
     *       [_ResponseBodySenderService_][] method `sendResponseBodyString()`
     *       for this purpose.
     */
    public function sendResponse(ResponseStruct $response) : void;
}
