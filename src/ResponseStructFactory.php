<?php
declare(strict_types=1);

namespace ResponseInterop\Interface;

/**
 * [_ResponseStructFactory_][] affords creating a new [_ResponseStruct_][]
 * instance.
 */
interface ResponseStructFactory
{
    /**
     * Creates a new [_ResponseStruct_][] instance.
     *
     * - Directives:
     *
     *     - Every call MUST return a new instance of [_ResponseStruct_][].
     *
     *     - Implementations MUST return a [_ResponseStruct_][] that is, when
     *       returned, fully independent of every other [_ResponseStruct_][],
     *       such that a change to the state of one does not affect the state
     *       of any other.
     *
     * - Notes:
     *
     *     - **Independence is a matter of effects, not of objects.** Sharing
     *       can be indirect: responses that share a
     *       [_ResponseHeadersCollection_][] or a body object leak into each
     *       other, as do bodies that are separate objects but hold the same
     *       resource. Cloning can share too, since PHP's `clone` is shallow:
     *       a factory that clones a prototype needs to give each copy its own
     *       [_ResponseHeadersCollection_][], and its own body unless the body
     *       is deeply immutable.
     *
     *     - **The initial values are implementation-specific.** A factory
     *       might return a response with no headers and an empty body.
     *       Alternatively, it might pre-populate application-wide defaults,
     *       such as a `content-type` header or security-related headers, so
     *       that every new response starts with them.
     */
    public function newResponse() : ResponseStruct;
}
