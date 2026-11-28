<?php
declare(strict_types=1);

namespace ResponseInterop\Interface;

/**
 * [_ResponseCookieHelperService_][] affords representing `set-cookie` header
 * values.
 *
 * It does so in two ways, allowing conversion between two representations:
 *
 * - as a `response_header_value_string`, for working with complete `set-cookie`
 *   header strings; and,
 *
 * - as a `response_cookie_array`, for working with `set-cookie` components
 *   more conveniently.
 *
 * @phpstan-import-type response_cookie_array from ResponseTypeAliases
 * @phpstan-import-type response_header_value_string from ResponseTypeAliases
 */
interface ResponseCookieHelperService
{
    /**
     * Parses a `response_header_value_string` into a `response_cookie_array`.
     *
     * - Directives:
     *     - Implementations MUST use a parsing algorithm equivalent to the one in
     *       [RFC 6265][] section 5.2.
     *
     *     - Implementations MAY ignore the attribute-specific parsing and validating
     *       algorithms in [RFC 6265][] sections 5.2.1 et al.
     *
     *     - Implementations MAY validate parsed attributes; implementations doing so
     *       MUST treat invalid attributes as missing.
     *
     *     - Implementations MUST return `null` when the parsed `<name-value-pair>`
     *       lacks a `%x3D` (`=`) character, or when the parsed cookie name is empty.
     *
     *     - Implementations MUST decode the parsed cookie name and value
     *       appropriately.
     *
     *     - Implementations MUST normalize parsed attribute names to lower case.
     *
     *     - Implementations MUST represent the value of attributes specified without
     *       `=<attribute-value>` as boolean `true`.
     *
     * - Notes:
     *
     *     - **These directives are specific but non-restrictive.** For example,
     *       cookie attributes other than the ones found in [RFC 6265][] may be parsed
     *       and captured into the `response_cookie_array`, such as `SameSite` and
     *       `Partitioned`.
     *
     *     - **The parsed cookie name and value are to be decoded.** For the
     *       value, this typically means [`rawurldecode()`][], which is how PHP
     *       fills `$_COOKIE`; [`urldecode()`][] would turn the `+` in a Base64
     *       value such as `abc+def` into a space. PHP does not decode names at
     *       all, so `a%20b` stays `a%20b`, and the appropriate decoding for a
     *       name is typically none.
     *
     *     - **Some attributes do not have values.** For example, the `HttpOnly`
     *       attribute is defined as having no accompanying value (i.e., it has no
     *       `=<attribute-value>` portion). Thus, if `HttpOnly` is present in the
     *       `response_header_value_string` as an attribute, its corresponding
     *       `response_cookie_array` element must be represented as
     *       `['httponly' => true]`. If it is not present as an attribute, it is
     *       missing, and thus should not be present in the `response_cookie_array`.
     *
     *       Note that this is different from an attribute having an empty value.
     *       For example, `expires=;` has an empty value. An implementation that
     *       does not validate attributes represents it as an empty string,
     *       `['expires' => '']`; one that does may treat it as missing, since an
     *       empty value is invalid for `expires`.
     *
     * @param response_header_value_string $setCookieString
     * @return ?response_cookie_array
     */
    public function parseResponseCookieString(string $setCookieString) : ?array;

    /**
     * Composes a `response_cookie_array` into a `response_header_value_string`.
     *
     * - Directives:
     *
     *     - Implementations MUST encode the cookie name and value
     *       appropriately.
     *
     *     - Implementations SHOULD use lower case for attribute names but MAY use any
     *       other case approved in the relevant RFCs.
     *
     *     - Implementations MUST omit `=<attribute-value>` when the attribute value
     *       is boolean `true`.
     *
     * - Notes:
     *
     *     - **These directives are specific but non-restrictive.** For example,
     *       cookie attributes other than the ones found in [RFC 6265][] may be
     *       composed into the `response_header_value_string`, such as `SameSite`
     *       and `Partitioned`.
     *
     *     - **The cookie name and value are to be encoded.** For the value,
     *       this typically means [`rawurlencode()`][], as [`setcookie()`][]
     *       uses; [`urlencode()`][] would encode a space as `+`, which
     *       `$_COOKIE` does not decode back, so `a b` would return as `a+b`.
     *       [`setcookie()`][] does not encode names at all, and rejects a name
     *       containing `=`, `,`, `;`, or whitespace. So the appropriate
     *       encoding for a name is typically none; an encoded `foo%5Bbar%5D`
     *       would not reach `$_COOKIE` as the array cookie `foo[bar]`.
     *
     *     - **An unencoded name can change the cookie's meaning.** A name
     *       containing `=` or `;` moves where the name ends and the
     *       attributes begin: `foo=bar` would be read as the cookie `foo`, and
     *       `x=1; Domain=example.com; y` as the cookie `x` with a `Domain`
     *       attribute. Implementations should reject such a name rather than
     *       compose it.
     *
     * @param response_cookie_array $cookie
     * @return response_header_value_string
     */
    public function composeResponseCookieString(array $cookie) : string;
}
