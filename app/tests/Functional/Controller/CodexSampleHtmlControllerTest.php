<?php

declare(strict_types=1);

namespace App\Tests\Functional\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class CodexSampleHtmlControllerTest extends WebTestCase
{
    public function testCodexSampleHtmlAccessible(): void
    {
        $client = static::createClient();

        $client->request('GET', '/codex');

        self::assertResponseIsSuccessful();
    }
}
