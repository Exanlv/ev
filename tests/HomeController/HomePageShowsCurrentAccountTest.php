<?php

declare(strict_types=1);

namespace Tests\HomeController;

use App\Actions\CreateNewUserAction;
use PHPUnit\Framework\Attributes\Test;
use Tempest\Auth\Authentication\Authenticator;
use Tests\IntegrationTestCase;

use function Tempest\Container\get;
use function Tempest\Intl\translate;

class HomePageShowsCurrentAccountTest extends IntegrationTestCase
{
    #[Test]
    public function current_user_is_shown_when_logged_in(): void
    {
        $account = get(CreateNewUserAction::class)
            ->execute('test-email@domain.com', 'password', 'username');

        get(Authenticator::class)->authenticate($account);

        $this->http
            ->get('/')
            ->assertOk()
            ->assertSee('test-email@domain.com')
            ->assertNotSee(translate('home.login.button'));
    }

    #[Test]
    public function login_modal_is_shown_when_unauthenticated(): void
    {
        $this->http->get('/')
            ->assertOk()
            ->assertSee(translate('home.login.description'))
            ->assertNotSee('home.logged-in.logout');
    }
}
