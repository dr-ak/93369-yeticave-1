<?php

/** @var string $nav_list */
/** @var string $title */
/** @var string $category_name */
/** @var string $description */
/** @var string $image_url */
/** @var int $current_bid */
/** @var int $min_bid */
/** @var string $remaining_time */
/** @var int $lot_id */
/** @var bool $can_bid */
/** @var string $error */
/** @var string $cost */
/** @var array $bids */

echo $nav_list;

?>

<section class="lot-item container">
    <h2><?= esc($title) ?></h2>
    <div class="lot-item__content">
        <div class="lot-item__left">
            <div class="lot-item__image">
                <img src="<?= esc($image_url) ?>" width="730" height="548" alt="<?= esc($title) ?>">
            </div>
            <p class="lot-item__category">Категория: <span><?= esc($category_name) ?></span></p>
            <p class="lot-item__description"><?= esc($description) ?></p>
        </div>
        <div class="lot-item__right">
            <?php if ($can_bid): ?>
                <div class="lot-item__state">
                    <?= $remaining_time ?>
                    <div class="lot-item__cost-state">
                        <div class="lot-item__rate">
                            <span class="lot-item__amount">Текущая цена</span>
                            <span class="lot-item__cost"><?= format_price($current_bid, false) ?></span>
                        </div>
                        <div class="lot-item__min-cost">
                            Мин. ставка <span><?= format_price($min_bid) ?></span>
                        </div>
                    </div>
                    <form class="lot-item__form" action="/lot?id=<?= (int)$lot_id ?>" method="post" autocomplete="off">
                        <p class="lot-item__form-item form__item <?= $error !== "" ? FORM_ITEM_INVALID_CLASS : "" ?>">
                            <label for="cost">Ваша ставка</label>
                            <input id="cost" type="text" name="cost" placeholder="<?= format_price($min_bid, false) ?>" value="<?= esc($cost) ?>">
                            <span class="form__error"><?= esc($error) ?></span>
                        </p>
                        <button type="submit" class="button">Сделать ставку</button>
                    </form>
                </div>
            <?php endif; ?>
            <?php if (!empty($bids)): ?>
                <div class="history">
                    <h3>История ставок (<span><?= count($bids) ?></span>)</h3>
                    <table class="history__list">
                        <?php foreach ($bids as $bid): ?>
                            <tr class="history__item">
                                <td class="history__name"><?= esc($bid["name"]) ?></td>
                                <td class="history__price"><?= format_price((int)$bid["amount"]) ?></td>
                                <td class="history__time"><?= esc(format_bid_time($bid["created_at"])) ?></td>

                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
