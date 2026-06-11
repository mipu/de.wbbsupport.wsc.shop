{include file='wbbShopBoxStyle'}

<div class="wbbShopBoxReviews">
	<ul class="sidebarItemList">
		{foreach from=$boxReviews item=entry}
			<li class="box24">
				<div class="sidebarItemTitle">
					<h3><a href="{$entry.review->getProductLink()}">{$entry.productTitle}</a></h3>
					<small class="wbbShopRating">{$entry.review->getFormattedRating()}</small>
					{if $entry.review->title}<p>{$entry.review->title}</p>{/if}
					<small>{user object=$entry.review->getUserProfile() template='abbreviated'} · {time time=$entry.review->time type='plainDate'}</small>
				</div>
			</li>
		{/foreach}
	</ul>
</div>
