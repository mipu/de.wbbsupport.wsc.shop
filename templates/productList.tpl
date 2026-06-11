{include file='header'}
{include file='wbbShopStyle'}

<div class="section wbbShop">
	<header class="boxHeadline">
		<h2>{if $activeCategoryTitle}{$activeCategoryTitle}{elseif $shopName}{$shopName}{else}Shop{/if}</h2>
	</header>
	<div class="boxContainer">
		{if $categories|count}
			<nav class="wbbShopCategoryNav box48">
				<ul class="inlineList">
					<li>{if !$activeCategoryID}<strong>{lang}wbb.shop.category.all{/lang}</strong>{else}<a href="{link controller='ProductList'}{/link}">{lang}wbb.shop.category.all{/lang}</a>{/if}</li>
					{foreach from=$categories item=category}
						<li>{if $category->categoryID == $activeCategoryID}<strong>{$category->title}</strong>{else}<a href="{link controller='ProductList'}categoryID={$category->categoryID}{/link}">{$category->title}</a>{/if}</li>
					{/foreach}
				</ul>
			</nav>
		{/if}

		{if $objects|count}
			<div class="wbbShopProductGrid">
				{foreach from=$objects item=product}
					<article class="wbbShopProductCard">
						<header class="wbbShopProductCard__header">
							<h3 class="wbbShopProductCard__title">
								<a href="{link controller='ProductDetail' id=$product->productID}{/link}">{$product->title}</a>
							</h3>
							{if $product->shortDescription}
								<p class="wbbShopProductCard__excerpt">{$product->shortDescription}</p>
							{/if}
						</header>

						{if $coverImages[$product->productID]}
							<div class="wbbShopProductCard__media">
								<a href="{link controller='ProductDetail' id=$product->productID}{/link}">
									<img src="{$coverImages[$product->productID].url}" alt="{$product->title}" loading="lazy">
								</a>
							</div>
						{/if}

						<footer class="wbbShopProductCard__footer">
							<p class="wbbShopProductCard__price wbbShopPrice">{$product->getFormattedPrice()}</p>
							<div class="wbbShopProductCard__actions">
								{if $supportsDirectDownload[$product->productID]}
									<a href="{link controller='ProductDownload' id=$product->productID}{/link}" class="button small">{lang}wbb.shop.product.download{/lang}</a>
								{else}
									<a href="{link controller='ProductDetail' id=$product->productID}{/link}" class="button small">{lang}wbb.shop.cart.add{/lang}</a>
								{/if}
							</div>
						</footer>
					</article>
				{/foreach}
			</div>

			{pages controller='ProductList' link=$paginationLink print=1 assign=pagesOutput}
			{unsafe:$pagesOutput}
		{else}
			<p class="info">{lang}wbb.shop.product.none{/lang}</p>
		{/if}
	</div>
</div>

{include file='footer'}
