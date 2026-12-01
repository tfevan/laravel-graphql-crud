<?php

declare(strict_types=1);

namespace Tests\Concerns;

use Illuminate\Testing\TestResponse;

trait InteractsWithGraphQL
{
    /**
     * Send a GraphQL request the way the first-party SPA does.
     */
    protected function sendGraphQL(string $query, array $variables = []): TestResponse
    {
        return $this->postJson(
            '/graphql',
            ['query' => $query, 'variables' => $variables],
            ['Origin' => config('app.url')],
        );
    }
}
