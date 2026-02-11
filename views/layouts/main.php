<?php
/** @var yii\web\View $this */

/** @var string $content */
use app\assets\AppAsset;
use app\widgets\Alert;
use yii\widgets\ActiveForm;
use yii\bootstrap4\Breadcrumbs;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use aryelds\sweetalert\SweetAlert;
use aryelds\sweetalert\SweetAlertAsset;
use app\controllers\Utils;
use app\controllers\Constants;

AppAsset::register($this);
SweetAlertAsset::register($this);
$this->registerJsFile('@web/js/solution.js', ['depends' => [\yii\web\JqueryAsset::class]]);
$this->registerCssFile(Yii::getAlias('@web/css/mediaelementplayer.min.css'));
$this->registerJsFile(Yii::getAlias('@web/js/mediaelement-and-player.min.js'), ['depends' => [\yii\web\JqueryAsset::class]]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="icon" type="image/png" href="<?= Yii::getAlias('@web') ?>/logo.png">
         <!-- Importing Poppins font from Google Fonts -->
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
        <style>
                body {
                    font-size: 13px;
                }
            </style>
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
    </head>
    <body class="d-flex flex-column h-100">
        <?php $this->beginBody() ?>

        <header>
            <?php
//            if (!Yii::$app->user->isGuest) {
//                NavBar::begin([
//                    'brandLabel' => Yii::$app->name,
//                    'brandUrl' => Yii::$app->homeUrl,
//                    'options' => [
//                        'class' => 'navbar navbar-expand-md navbar-dark bg-dark fixed-top',
//                    ],
//                ]);
//                echo Nav::widget([
//                    'options' => ['class' => 'navbar-nav navbar-left'],
//                    'items' => [
//                            ['label' => 'Home', 'url' => ['/site/index']],
//                            ['label' => 'About', 'url' => ['/site/about']],
//                            ['label' => 'Contact', 'url' => ['/site/contact']],
//                        Yii::$app->user->isGuest ? (
//                                    ['label' => 'Login', 'url' => ['/site/login']]
//                                ) : (
//                                '<li>'
//                                . Html::beginForm(['/site/logout'], 'post', ['class' => 'form-inline'])
//                                . Html::submitButton(
//                                        'Logout (' . Yii::$app->user->identity->username . ')', ['class' => 'btn btn-link logout']
//                                )
//                                . Html::endForm()
//                                . '</li>'
//                                )
//                    ],
//                ]);
//                NavBar::end();
//            }
            ?>
        </header>

        <?php if (!Yii::$app->user->isGuest): ?>
            <main role="main" class="flex-shrink-0">
                <div class="container container-2">
                    <div class="main_wrapper">

                        <div class="main_wrapper_left">
                            <div class="side_nav_logo">
                                <?= Html::img('@web/images/logo_green.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                            </div>

                            <ul class="navbar-nav-soln">
                                <li class="side_nav_menu_item  <?php if ($this->title === "Dashboard"): ?>  side_nav_active <?php endif; ?>">
                                    <a href="/">
                                        <?= Html::img('@web/images/nav_icon_home.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                        Dashboard
                                    </a>
                                </li>
                                <li class="side_nav_menu_item  <?php if (str_starts_with($this->title, "Content") || $this->title === "Add Content"): ?>  side_nav_active <?php endif; ?>">
                                    <a href="/content">
                                        <?= Html::img('@web/images/nav_icon_content.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                        Content
                                    </a>
                                </li>
                                <li class="side_nav_menu_item  <?php if ($this->title === "Releases"): ?>  side_nav_active <?php endif; ?>">
                                    <a href="/releases">
                                        <?= Html::img('@web/images/nav_icon_releases.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                        Releases
                                    </a>
                                </li>
                                <li class="side_nav_menu_item  <?php if (str_starts_with($this->title, "Order")): ?>  side_nav_active <?php endif; ?>">
                                    <a href="/orders">
                                        <?= Html::img('@web/images/nav_icon_orders.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                        Orders
                                    </a>
                                </li>
                                <li class="side_nav_menu_item <?php if (str_starts_with($this->title, "Purchases")): ?> side_nav_active <?php endif; ?>">
                                    <a href="/purchases">
                                        <?= Html::img('@web/images/nav_icon_orders.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                        Purchases
                                    </a>
                                </li>
                                <li class="side_nav_menu_item  <?php if ($this->title === "Statement"): ?>  side_nav_active <?php endif; ?>">
                                    <a href="/transactions">
                                        <?= Html::img('@web/images/nav_icon_statement.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                        Statement
                                    </a>
                                </li>
                                <?php if (Yii::$app->user->identity->userType == Constants::USER_TYPE_ADMIN): ?>
                                    <li class="side_nav_menu_item  <?php if ($this->title === "Artists"): ?>  side_nav_active <?php endif; ?>">
                                        <a href="/artists">
                                            <?= Html::img('@web/images/nav_icon_artists.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                            Artists
                                        </a>
                                    </li>

                                    <li class="side_nav_menu_item  <?php if ($this->title === "Customers"): ?>  side_nav_active <?php endif; ?>">
                                        <a href="/customers">
                                            <?= Html::img('@web/images/nav_icon_customers.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                            Customers
                                        </a>
                                    </li>

                                    <li class="side_nav_menu_item  <?php if ($this->title === "Users"): ?>  side_nav_active <?php endif; ?>">
                                        <a href="/user">
                                            <?= Html::img('@web/images/nav_icon_users.png', ['alt' => 'logo', 'width' => '100', 'height' => '100']); ?>
                                            Users
                                        </a>
                                    </li>
                                <?php else: ?>

                                <?php endif; ?>

                                <?php
                                $logoutClass = "";
                                if (Yii::$app->user->identity->userType != Constants::USER_TYPE_ADMIN):
                                    $logoutClass = "side_nav_logout";
                                endif;
                                ?>
                                <li class="side_nav_menu_item <?= $logoutClass ?>">
                                    <?php
                                    echo Html::beginForm(['/site/logout'], 'post', ['class' => 'form-inline'])
                                    . Html::submitButton(
                                            '<img src="/images/nav_icon_logout.png">Logout', ['class' => 'btn btn-link logout']
                                    )
                                    . Html::endForm()
                                    ?>
                                    </a>
                                </li>
                            </ul>

                            <footer class="site_footer mt-auto py-3 text-muted">
                                <div class="container">
                                    <p class="float-left">&copy; Dignify Your Craft <?= date('Y') ?></p>
                                    <p class="float-right"></p>
                                </div>
                            </footer>
                        </div>
                        <div class="main_wrapper_right">
                            <div class="title_banner">
                                <div class="page_title">
                                    <?= $this->title ?>
                                </div>
                                <div class="title_right">
                                    <div class="title_user_bio">
                                        <div>
                                            <div class="title_user_bio_name">
                                                <?= Yii::$app->user->identity->name ?>
                                            </div>
                                            <div class="title_user_bio_summary">
                                                <?= Yii::$app->user->identity->email ?>
                                            </div>
                                        </div>
                                    </div>
                                <div class="title_user_image">
                                  <?= Html::a(
                                      Html::img('@web/images/user_avatar.png', ['alt' => 'logo', 'width' => '56', 'height' => '56']),
                                      ['site/profile'], // replace 'profile/view' with the correct route to your profile page
                                      ['class' => 'profile-link']
                                  ); ?>
                                </div>
                                </div>
                            </div>
                            <?= Alert::widget() ?>
                            <?= $content ?>
                        </div>
                    </div>
                </div>
            </main>
        <?php else: ?>

            <main role="main" class="flex-shrink-0">
                <div class="container container-2">
                    <?php
                    if (!Yii::$app->user->isGuest) {
                        echo Breadcrumbs::widget([
                            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
                        ]);

                        echo Alert::widget();
                    }
                    ?>
                    <?= $content ?>
                </div>
            </main>

        <?php endif; ?>


        <?php $this->endBody() ?>
    </body>
</html>
<?php $this->endPage() ?>
