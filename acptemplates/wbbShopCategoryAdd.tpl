{if $action == 'add'}{include file='header' __disableEncoding=true pageTitle='wbb.shop.category.add'}{else}{include file='header' __disableEncoding=true pageTitle='wbb.shop.category.edit'}{/if}

<div class="section">
	<header class="boxHeadline">
		<h2>{if $action == 'add'}{lang}wbb.shop.category.add{/lang}{else}{lang}wbb.shop.category.edit{/lang}{/if}</h2>
		<nav class="boxHeadlineNavigation">
			<a href="{link controller='CategoryList'}{/link}" class="button">{lang}wcf.acp.menu.link.wbb.shop.category.list{/lang}</a>
		</nav>
	</header>
	<div class="boxContainer">
		{unsafe:$form->getHtml()}
	</div>
</div>

{include file='footer'}
