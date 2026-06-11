{include file='header'}
{include file='wbbShopStyle'}

<div class="section wbbShop">

	<header class="boxHeadline">
		<h2>{$product->title}</h2>
	</header>

	<div class="boxContainer">

		{if $successMessage}<p class="success">{$successMessage}</p>{/if}
		{if $errorMessage}<p class="error">{$errorMessage}</p>{/if}

		<div class="wbbShopProductDetail"{if $reactionAttributes} {unsafe:$reactionAttributes}{/if}>

			{if $coverImage}
				<div class="wbbShopProductCover">
					<img src="{$coverImage.url}" alt="{$product->title}">
				</div>
			{/if}

			{if $subpages|count}
				<nav class="wbbShopSubpageNav box48">
					<ul class="inlineList">
						<li><a href="{link controller='ProductDetail' id=$product->productID}{/link}">{lang}wbb.shop.subpage.overview{/lang}</a></li>
						{foreach from=$subpages item=page}
							<li><a href="{link controller='ProductSubpageDetail' id=$product->productID pageID=$page->pageID}{/link}">{$page->title}</a></li>
						{/foreach}
					</ul>
				</nav>
			{/if}

			<div class="section tabMenuContainer wbbShopProductTabs" data-active="{$activeProductTab}">
				<nav class="tabMenu">
					<ul>
						<li><a href="#wbbShopOverview">{lang}wbb.shop.subpage.overview{/lang}</a></li>
						<li><a href="#wbbShopReviews">{lang}wbb.shop.review.list{/lang}{if $productReviewSummary.count} {$productReviewSummary.count}{/if}</a></li>
						<li><a href="#wbbShopReviewWrite">{lang}wbb.shop.review.writeTab{/lang}</a></li>
						{if $hasDownloadableFile}
							<li><a href="#wbbShopVersions">{lang}wbb.shop.product.versions{/lang} {$packageFiles|count}</a></li>
						{/if}
					</ul>
				</nav>

				<div id="wbbShopOverview" class="tabMenuContent">
					<div class="productDescription wbbShopRichText">{unsafe:$productDescription}</div>

					{if $features|count}
						<h3>{lang}wbb.shop.feature.list{/lang}</h3>
						<ul class="wbbShopFeatureList">
							{foreach from=$features item=feature}
								<li>
									<strong>{$feature->title}</strong>
									{if $feature->description}<br><span>{$feature->description}</span>{/if}
								</li>
							{/foreach}
						</ul>
					{/if}

					<p class="wbbShopPrice">{$product->getFormattedPrice()}</p>

					{if $screenshots|count || $galleryImages|count}
						<h3>{lang}wbb.shop.product.screenshots{/lang}</h3>
						<div class="wbbShopScreenshotGrid">
							{foreach from=$screenshots item=image}
								<a href="{$image.url}" target="_blank" rel="noopener">
									<img src="{$image.url}" alt="{if $image.title}{$image.title}{else}{$product->title}{/if}" loading="lazy">
								</a>
							{/foreach}
							{foreach from=$galleryImages item=image}
								<a href="{$image.url}" target="_blank" rel="noopener">
									<img src="{$image.url}" alt="{if $image.title}{$image.title}{else}{$product->title}{/if}" loading="lazy">
								</a>
							{/foreach}
						</div>
					{/if}

					{if $supportsDirectDownload}
						<a href="{link controller='ProductDownload' id=$product->productID}{/link}" class="button primary">{lang}wbb.shop.product.download{/lang}</a>
						{if !$hasDownloadableFile}
							<p class="info">{lang}wbb.shop.download.noFile{/lang}</p>
						{/if}
					{else}
						<form method="post" action="{link controller='Cart' action='add'}{/link}">
							<input type="hidden" name="productID" value="{$product->productID}">
							{csrfToken}
							<button type="submit" class="button primary">{lang}wbb.shop.cart.add{/lang}</button>
						</form>
					{/if}

				</div>

				<div id="wbbShopReviews" class="tabMenuContent">
					<div class="wbbShopReviewTabHeader">
						{if $canReviewProducts && !$userAlreadyReviewed}
							<a href="#wbbShopReviewWrite" class="button small">+ {lang}wbb.shop.review.writeTab{/lang}</a>
						{/if}
					</div>

					{if $productReviewSummary.count}
						<p class="wbbShopReviewSummary">
							<span class="wbbShopRating" aria-label="{$productReviewSummary.average}">{lang}wbb.shop.review.average{/lang}: {$productReviewSummary.average} / 5</span>
							<small>({$productReviewSummary.count} {lang}wbb.shop.review.countLabel{/lang})</small>
						</p>
					{/if}

					{if $productReviews|count}
						<ul class="wbbShopReviewList">
							{foreach from=$productReviews item=review}
								<li class="box48">
									<div>
										<strong>{user object=$review->getUserProfile() template='abbreviated'}</strong>
										<span class="wbbShopRating">{$review->getFormattedRating()}</span>
										<small>{time time=$review->time type='plainDate'}</small>
										{if $review->title}<h4>{$review->title}</h4>{/if}
										{if $review->message}<p>{unsafe:$review->getFormattedMessage()}</p>{/if}
									</div>
								</li>
							{/foreach}
						</ul>
					{else}
						<p class="info">{lang}wbb.shop.review.emptyInvite{/lang}</p>
					{/if}
				</div>

				<div id="wbbShopReviewWrite" class="tabMenuContent">
					{if $canReviewProducts && !$userAlreadyReviewed}
						<form method="post" class="wbbShopReviewForm">
							{csrfToken}
							<dl>
								<dt>{lang}wbb.shop.review.rating{/lang}</dt>
								<dd>
									<div class="wbbShopStarPicker" role="radiogroup" aria-label="{lang}wbb.shop.review.rating{/lang}">
										<label class="wbbShopStarOption">
											<input type="radio" name="rating" value="1" required>
											<span class="wbbShopStarLabel" title="1 {lang}wbb.shop.review.starLabel{/lang}">★</span>
										</label>
										<label class="wbbShopStarOption">
											<input type="radio" name="rating" value="2">
											<span class="wbbShopStarLabel" title="2 {lang}wbb.shop.review.starsLabel{/lang}">★★</span>
										</label>
										<label class="wbbShopStarOption">
											<input type="radio" name="rating" value="3">
											<span class="wbbShopStarLabel" title="3 {lang}wbb.shop.review.starsLabel{/lang}">★★★</span>
										</label>
										<label class="wbbShopStarOption">
											<input type="radio" name="rating" value="4">
											<span class="wbbShopStarLabel" title="4 {lang}wbb.shop.review.starsLabel{/lang}">★★★★</span>
										</label>
										<label class="wbbShopStarOption">
											<input type="radio" name="rating" value="5" checked>
											<span class="wbbShopStarLabel" title="5 {lang}wbb.shop.review.starsLabel{/lang}">★★★★★</span>
										</label>
									</div>
								</dd>
								<dt><label for="reviewTitle">{lang}wbb.shop.review.title{/lang}</label></dt>
								<dd><input type="text" name="title" id="reviewTitle" class="long" maxlength="255"></dd>
								<dt><label for="reviewMessage">{lang}wbb.shop.review.message{/lang}</label></dt>
								<dd><textarea name="message" id="reviewMessage" rows="5" class="long"></textarea></dd>
							</dl>
							<button type="submit" name="addReview" value="1" class="button primary">{lang}wbb.shop.review.submit{/lang}</button>
						</form>
					{elseif $canReviewProducts && $userAlreadyReviewed}
						<p class="info">{lang}wbb.shop.review.alreadyExists{/lang}</p>
					{elseif !$__wcf->user->userID}
						<p class="info">{lang}wbb.shop.review.loginRequired{/lang}</p>
					{else}
						<p class="info">{lang}wbb.shop.review.noPermission{/lang}</p>
					{/if}
				</div>

				{if $hasDownloadableFile}
					<div id="wbbShopVersions" class="tabMenuContent">
						<ul class="wbbShopVersionList">
							{foreach from=$packageFiles item=packageFile}
								<li>{$packageFile->version} ({$packageFile->filename})</li>
							{/foreach}
						</ul>
					</div>
				{/if}
			</div>

			{if MODULE_LIKE && $productReactionsEnabled}
				<footer class="wbbShopReactions entry__footer">
					{if $__wcf->session->getPermission('user.like.canViewLike')}
						<div class="article__reactionSummary">
							{include application='wcf' file='reactionSummaryList' reactionData=$productLikeData objectType='de.wbbsupport.wsc.shop.likeableProduct' objectID=$product->productID}
						</div>
					{/if}

					{if $__wcf->user->userID && $__wcf->session->getPermission('user.like.canLike')}
						<div class="entry__footerButtons">
							<button
								type="button"
								class="button jsTooltip reactButton{if $productLikeData[$product->productID]|isset && $productLikeData[$product->productID]->reactionTypeID} active{/if}"
								title="{lang}wcf.reactions.react{/lang}"
								data-reaction-type-id="{if $productLikeData[$product->productID]|isset && $productLikeData[$product->productID]->reactionTypeID}{$productLikeData[$product->productID]->reactionTypeID}{else}0{/if}"
							>
								{icon name='face-smile'}
							</button>
						</div>
					{/if}
				</footer>
			{elseif MODULE_LIKE && !$productReactionsEnabled}
				<p class="info">{lang}wbb.shop.reaction.unavailable{/lang}</p>
			{/if}

		</div>

	</div>

</div>

{if MODULE_LIKE && $productReactionsEnabled}
	<script data-relocate="true">
		require(['WoltLabSuite/Core/Ui/Reaction/Handler'], (UiReactionHandler) => {
			new UiReactionHandler('de.wbbsupport.wsc.shop.likeableProduct', {
				canReact: {if $__wcf->user->userID && $__wcf->session->getPermission('user.like.canLike')}true{else}false{/if},
				canReactToOwnContent: true,
				canViewReactions: {if $__wcf->session->getPermission('user.like.canViewLike')}true{else}false{/if},
				containerSelector: '.wbbShopProductDetail',
			});
		});
	</script>
{/if}

{include file='footer'}
