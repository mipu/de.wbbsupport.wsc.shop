{include file='header'}



<div class="section">

	<header class="boxHeadline">

		<h2>{$product->title} – {$subpage->title}</h2>

	</header>

	<div class="boxContainer">

		<div class="wbbShopProductSubpage">

			{if $subpages|count}

				<nav class="wbbShopSubpageNav box48">

					<ul class="inlineList">

						<li><a href="{link controller='ProductDetail' id=$product->productID}{/link}">{lang}wbb.shop.subpage.overview{/lang}</a></li>

						{foreach from=$subpages item=page}

							<li>{if $page->pageID == $subpage->pageID}<strong>{$page->title}</strong>{else}<a href="{link controller='ProductSubpageDetail' id=$product->productID pageID=$page->pageID}{/link}">{$page->title}</a>{/if}</li>

						{/foreach}

					</ul>

				</nav>

			{/if}



			<div class="productSubpageContent wbbShopRichText">{unsafe:$subpageContent}</div>



			<p><a href="{link controller='ProductDetail' id=$product->productID}{/link}" class="button">{lang}wbb.shop.subpage.backToProduct{/lang}</a></p>

		</div>

	</div>

</div>



{include file='footer'}

