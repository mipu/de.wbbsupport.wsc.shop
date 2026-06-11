{include file='wbbShopBoxStyle'}

<div class="wbbShopBoxProductList">

	<ul class="sidebarItemList">

		{foreach from=$boxProducts item=product}

			<li class="box48">

				{if $coverImages[$product->productID]}

					<span class="wbbShopBoxProductList__image">

						<a href="{link controller='ProductDetail' id=$product->productID}{/link}">

							<img src="{$coverImages[$product->productID].url}" alt="{$product->title}" loading="lazy">

						</a>

					</span>

				{else}

					<span class="icon icon48">{icon name='box'}</span>

				{/if}

				<div class="sidebarItemTitle">

					<h3><a href="{link controller='ProductDetail' id=$product->productID}{/link}">{$product->title}</a></h3>

					<small>{$product->getFormattedPrice()}</small>

				</div>

			</li>

		{/foreach}

	</ul>

</div>

