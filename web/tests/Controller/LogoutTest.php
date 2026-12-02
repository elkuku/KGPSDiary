<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LogoutTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();
    }

    public function testLogoutWithGetIsNotAllowed(): void
    {
        $this->client->loginUser($this->user('user'));

        $this->client->request('GET', '/logout');

        self::assertResponseStatusCodeSame(405);
    }

    public function testLogoutWithPostEndsTheSession(): void
    {
        $this->client->loginUser($this->user('user'));

        $crawler = $this->client->request('GET', '/');

        $form = $crawler->selectButton('Logout')->form();
        $this->client->submit($form);

        self::assertResponseRedirects('/', 302);

        // The session ended: a protected page sends the visitor to the login.
        $this->client->request('GET', '/map');

        self::assertResponseRedirects('/login', 302);
    }

    private function user(string $identifier): User
    {
        $users = self::getContainer()->get(UserRepository::class);
        self::assertInstanceOf(UserRepository::class, $users);
        $user = $users->findOneBy(['identifier' => $identifier]);
        self::assertInstanceOf(User::class, $user);

        return $user;
    }
}
