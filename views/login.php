<?php

/**
 * @var \League\Plates\Template\Template $this
 * @var \App\Views\LoginView $view
 */

use function Tempest\Intl\translate;

?>

<?php $this->layout('base', ['view' => $view]) ?>

<div class="row align-items-md-stretch">
    <div class="col-md-6">
        <div class="h-100 p-5 text-bg-secondary rounded-3">
            <h2>
                <?= translate('login.login.title') ?>
            </h2>
            <p>
                <?= translate('login.login.description') ?>
            </p>
            <form method="POST" action="/login">
                <div class="mb-3">
                    <input type="email" class="form-control" placeholder="<?= translate('login.login.fields.email') ?>" name="email">
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" placeholder="<?= translate('login.login.fields.password') ?>" name="password">
                </div>
                <input class="btn btn-outline-light" type="submit" value="<?= translate('login.login.action') ?>">
            </form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="h-100 p-5 bg-body-tertiary rounded-3">
            <h2>
                <?= translate('login.register.title') ?>
            </h2>
            <p>
                <?= translate('login.register.description') ?>
            </p>
            <form method="POST" action="/register">
                <div class="mb-3">
                    <p class="fw-lighter">
                        <?= translate('login.register.field-descriptions.email') ?>
                    </p>
                    <input type="email" class="form-control" placeholder="<?= translate('login.register.fields.email') ?>" name="email">
                </div>
                <div class="mb-3">
                    <p class="fw-lighter">
                        <?= translate('login.register.field-descriptions.username') ?>
                    </p>
                    <input type="text" class="form-control" placeholder="<?= translate('login.register.fields.username') ?>" name="username">
                </div>
                <div class="mb-3">
                    <p class="fw-lighter">
                        <?= translate('login.register.field-descriptions.password') ?>
                    </p>
                    <input type="password" class="form-control" placeholder="<?= translate('login.register.fields.password') ?>" name="password">
                </div>
                <input class="btn btn-outline-dark" type="submit" value="<?= translate('login.login.action') ?>">
            </form>
        </div>
    </div>
</div>
