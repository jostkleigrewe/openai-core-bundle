<?php

declare(strict_types=1);

namespace Jostkleigrewe\OpenAiCoreBundle\Dto\Client;

use Jostkleigrewe\OpenAiCoreBundle\Dto\Client\Core\Choice;
use Jostkleigrewe\OpenAiCoreBundle\Dto\Client\Core\Usage;

/**
 * Class ChatCompletionsV1
 *
 * Represents a completion response from the API. Note: both the streamed and non-streamed
 * response objects share the same shape (unlike the chat endpoint).
 *
 * @link https://platform.openai.com/docs/api-reference/completions/object
 */
readonly class CompletionsV1Response
{
    /**
     * A unique identifier for the completion.
     *
     * @var string $id
     */
    public readonly string $id;

    /**
     * The list of completion choices the model generated for the input prompt.
     *
     * @var Choice[] $choices
     */
    public readonly array $choices;

    /**
     * The Unix timestamp (in seconds) of when the completion was created.
     *
     * @var int $created
     */
    public readonly int $created;

    /**
     * The model used for completion.
     *
     * @var string $model
     */
    public readonly string $model;

    /**
     * The object type, which is always "text_completion"
     *
     * @var string $object
     */
    public readonly string $object;

    /**
     * Usage statistics for the completion request.
     *
     * @var Usage $usage
     */
    public readonly Usage $usage;



}