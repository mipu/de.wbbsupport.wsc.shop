{if $action == 'add'}{include file='header' __disableEncoding=true pageTitle='wbb.shop.membership.add'}{else}{include file='header' __disableEncoding=true pageTitle='wbb.shop.membership.edit'}{/if}

<div class="section">
	<header class="boxHeadline">
		<h2>{if $action == 'add'}{lang}wbb.shop.membership.add{/lang}{else}{lang}wbb.shop.membership.edit{/lang}{/if}</h2>
		<nav class="boxHeadlineNavigation">
			<a href="{link controller='MembershipList'}{/link}" class="button">{lang}wcf.acp.menu.link.wbb.shop.membership.list{/lang}</a>
		</nav>
	</header>
	<div class="boxContainer">
		{unsafe:$form->getHtml()}
	</div>
</div>

{include file='footer'}
