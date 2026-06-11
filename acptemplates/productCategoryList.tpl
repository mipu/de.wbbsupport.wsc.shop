{include file='header' __disableEncoding=true}

<div class="section">
	<header class="boxHeadline">
		<h2>{lang}wcf.acp.menu.link.wbb.shop.category.list{/lang}</h2>
		<nav class="boxHeadlineNavigation">
			<a href="{link controller='CategoryAdd'}{/link}" class="button primary">{lang}wbb.shop.category.add{/lang}</a>
		</nav>
	</header>
	<div class="boxContainer">
		<table class="table">
			<thead>
				<tr>
					<th>{lang}wbb.shop.category.title{/lang}</th>
					<th>{lang}wbb.shop.category.showOrder{/lang}</th>
					<th>{lang}wbb.shop.category.status{/lang}</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				{foreach from=$objects item=category}
					<tr>
						<td>{$category->title}</td>
						<td>{$category->showOrder}</td>
						<td>{if $category->isDisabled}<span class="badge red">{lang}wbb.shop.category.status.disabled{/lang}</span>{else}<span class="badge green">{lang}wbb.shop.category.status.active{/lang}</span>{/if}</td>
						<td class="columnButtons">
							<a href="{link controller='CategoryEdit' id=$category->categoryID}{/link}" class="button small">{lang}wcf.global.button.edit{/lang}</a>
						</td>
					</tr>
				{foreachelse}
					<tr><td colspan="4" class="info">{lang}wbb.shop.category.noneAvailable{/lang}</td></tr>
				{/foreach}
			</tbody>
		</table>
	</div>
</div>

{include file='footer'}
