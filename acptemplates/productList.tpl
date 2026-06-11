{include file='header' __disableEncoding=true}

<div class="section">
	<header class="boxHeadline"><h2>{lang}wcf.acp.menu.link.wbb.shop.product.list{/lang}</h2></header>
	<div class="boxContainer">
		<table class="table jsObjectAction">
			<thead>
				<tr>
					<th>{lang}wbb.shop.product.title{/lang}</th>
					<th>{lang}wbb.shop.product.package{/lang}</th>
					<th>{lang}wbb.shop.product.price{/lang}</th>
					<th>{lang}wbb.shop.product.typeLabel{/lang}</th>
					<th>{lang}wbb.shop.product.status{/lang}</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				{foreach from=$objects item=product}
					<tr>
						<td><a href="{link controller='ProductEdit' id=$product->productID}{/link}">{$product->title}</a></td>
						<td>{if $product->packageIdentifier}<code>{$product->packageIdentifier}</code>{else}–{/if}</td>
						<td>{$product->getFormattedPrice()}</td>
						<td>{lang}wbb.shop.product.type.{$product->productType}{/lang}</td>
						<td>{if $product->isDisabled}<span class="badge red">{lang}wbb.shop.product.status.disabled{/lang}</span>{else}<span class="badge green">{lang}wbb.shop.product.status.active{/lang}</span>{/if}</td>
						<td class="columnButtons">
							<a href="{link controller='ProductEdit' id=$product->productID}{/link}" class="button small">{lang}wcf.global.button.edit{/lang}</a>
							<a href="{link controller='ProductPackage' id=$product->productID}{/link}" class="button small">{lang}wbb.shop.package.manage{/lang}</a>
							<a href="{link controller='ProductImage' id=$product->productID}{/link}" class="button small">{lang}wbb.shop.image.manage{/lang}</a>
							<a href="{link controller='ProductFeature' id=$product->productID}{/link}" class="button small">{lang}wbb.shop.feature.manage{/lang}</a>
							<a href="{link controller='ProductSubpage' id=$product->productID}{/link}" class="button small">{lang}wbb.shop.subpage.manage{/lang}</a>
						</td>
					</tr>
				{foreachelse}
					<tr><td colspan="6" class="info">Keine Produkte.</td></tr>
				{/foreach}
			</tbody>
		</table>
	</div>
</div>

{include file='footer'}
