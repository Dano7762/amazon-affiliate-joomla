<?php
/**
 * AAJ - Template compact (colonne latérale), utilisé aussi pour les listes
 *
 * @var \Aaj\Component\Aaj\Administrator\Helper\RenderHelper $r
 */

defined('_JEXEC') or die;
?>
<div class="<?php echo $r->getProductContainerClasses('aaj-product aaj-product--widget-small'); ?>" <?php echo $r->getProductContainerData(); ?>>

    <div class="aaj-product__thumb">
        <a href="<?php echo $r->getProductUrl(); ?>" target="_blank" rel="nofollow noopener sponsored">
            <img class="aaj-product__image"
                 src="<?php echo $r->getProductImage('small'); ?>"
                 alt="<?php echo $r->getProductImageAlt(); ?>" />
        </a>
    </div>

    <div class="aaj-product__content">
        <a class="aaj-product__title" href="<?php echo $r->getProductUrl(); ?>" target="_blank" rel="nofollow noopener sponsored">
            <?php echo $r->getProductTitle(); ?>
        </a>
        <?php if ($r->showAdvertisedPrice()) : ?>
        <div class="aaj-product__pricing">
            <span class="aaj-product__price aaj-product__price--current"><?php echo $r->getProductPricing(); ?></span>
            <?php if ($r->productIsOnSale()) : ?>
            <span class="aaj-product__price aaj-product__price--saved"><?php echo $r->getSavedText(); ?></span>
            <?php endif; ?>
            <?php echo $r->getProductCheckPrime(); ?>
        </div>
        <?php endif; ?>
    </div>

</div>
