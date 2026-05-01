<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/header.php');
$APPLICATION->SetTitle('Главная');
?>
<section class="who-area-are pad-90" id="about_us">
    <div class="container">
        <h2 class="title-1">
            <? $APPLICATION->IncludeComponent(
                "bitrix:main.include",
                ".default",
                [
                    "AREA_FILE_SHOW" => "file",
                    "PATH" => "/about/index_about_title.php",
                ],
                false
            ); ?>
        </h2>
        <div class="row">
            <div class="col-md-7">
                <div class="who-we">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        ".default",
                        [
                            "AREA_FILE_SHOW" => "file",
                            "PATH" => "/about/index_about_text.php",
                        ],
                        false
                    ); ?>
                </div>
            </div>
            <div class="col-md-5">
                <div class="about-bg">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        ".default",
                        [
                            "AREA_FILE_SHOW" => "file",
                            "PATH" => "/about/index_about_image.php",
                        ],
                        false
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?
require($_SERVER['DOCUMENT_ROOT'] . '/bitrix/footer.php');
?>