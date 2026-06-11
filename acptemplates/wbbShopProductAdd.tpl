{if $action == 'add'}{include file='header' __disableEncoding=true pageTitle='wbb.shop.product.add'}{else}{include file='header' __disableEncoding=true pageTitle='wbb.shop.product.edit'}{/if}

<div class="section">
	<header class="boxHeadline">
		<h2>{if $action == 'add'}{lang}wbb.shop.product.add{/lang}{else}{lang}wbb.shop.product.edit{/lang}{/if}</h2>
		<nav class="boxHeadlineNavigation">
			<a href="{link controller='ProductList'}{/link}" class="button">{lang}wcf.acp.menu.link.wbb.shop.product.list{/lang}</a>
			{if $action == 'edit' && $productPackageLink}
				<a href="{$productPackageLink}" class="button">{lang}wbb.shop.package.manage{/lang}</a>
			{/if}
			{if $action == 'edit' && $productImageLink}
				<a href="{$productImageLink}" class="button">{lang}wbb.shop.image.manage{/lang}</a>
			{/if}
		</nav>
	</header>
	<div class="boxContainer">
		{if $action == 'edit' && $productImages|count}
			<h3>{lang}wbb.shop.image.uploadedFiles{/lang}</h3>
			<table class="table">
				<thead>
					<tr>
						<th>{lang}wbb.shop.image.preview{/lang}</th>
						<th>{lang}wbb.shop.image.type{/lang}</th>
						<th>{lang}wbb.shop.image.isCover{/lang}</th>
					</tr>
				</thead>
				<tbody>
					{foreach from=$productImages item=image}
						<tr>
							<td><img src="{$image->getUrl()}" alt="{$image->title}" style="max-width:120px;max-height:80px;"></td>
							<td>{lang}wbb.shop.image.type.{$image->imageType}{/lang}</td>
							<td>{if $image->isCover}<span class="badge green">{lang}wbb.shop.image.cover{/lang}</span>{/if}</td>
						</tr>
					{/foreach}
				</tbody>
			</table>
			<p class="info">{lang}wbb.shop.product.images.editHint{/lang}</p>
		{/if}

		{unsafe:$form->getHtml()}
	</div>
</div>

{include file='footer'}
