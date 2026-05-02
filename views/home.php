<?php

/**
 * @var \League\Plates\Template\Template $this
 * @var \App\Views\HomeView $view
 */

use function Tempest\Intl\translate;

?>

<?php $this->layout('base', ['view' => $view]) ?>

<div class="p-5 mb-4 bg-body-tertiary rounded-3">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">
            <?= translate('home.title') ?>
        </h1>

        <p class="col-md-8 fs-4">
            <?= translate('home.description') ?>
        </p>


    </div>
</div>

<div class="row align-items-md-stretch">
    <div class="col-md-6">
        <div class="h-100 p-5 text-bg-dark rounded-3">
            <h2>
                <?= translate('home.example.title') ?>
            </h2>
            <p>
                <?= translate('home.example.description') ?>
            </p>
            <button class="btn btn-outline-light" type="button">
                <?= translate('home.example.button') ?>
            </button>
        </div>
    </div>
    <?php if ($view->currentUser === null): ?>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-body-tertiary rounded-3">
                <h2>
                    <?= translate('home.login.title') ?>
                </h2>
                <p>
                    <?= translate('home.login.description') ?>
                </p>
                <a class="btn btn-outline-dark" type="button" href="/login">
                    <?= translate('home.login.button') ?>
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-body-tertiary rounded-3">
                <h2>
                    <?= translate('home.logged-in.title') ?>
                </h2>
                <p>
                    <?= translate('home.logged-in.description', email: $view->currentUser->email) ?>
                </p>
                <a class="btn btn-outline-dark" type="button" href="/dashboard">
                    <?= translate('home.logged-in.button') ?>
                </a>
                <a class="btn btn-outline-dark" type="button" href="/logout">
                    <?= translate('home.logged-in.logout') ?>
                </a>
            </div>
        </div>
    <?php endif ?>
</div>
