<style>
.wbbShop .wbbShopCategoryNav {
	margin-bottom: 1.5rem;
}

.wbbShopProductGrid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
	gap: 1.75rem;
}

.wbbShopProductCard {
	display: flex;
	flex-direction: column;
	min-height: 420px;
	padding: 1.35rem;
	border-radius: 8px;
	border: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.12));
	background: var(--wcfContentContainerBackground, rgba(0, 0, 0, 0.18));
	box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
}

.wbbShopProductCard__header {
	margin-bottom: 1rem;
}

.wbbShopProductCard__title {
	margin: 0 0 0.5rem;
	font-size: 1.35rem;
	line-height: 1.3;
}

.wbbShopProductCard__title a {
	text-decoration: none;
}

.wbbShopProductCard__excerpt {
	margin: 0;
	color: var(--wcfContentDimmedText, rgba(255, 255, 255, 0.72));
	font-size: 0.98rem;
	line-height: 1.5;
	min-height: 3rem;
}

.wbbShopProductCard__media {
	margin: 0 0 1.25rem;
	border-radius: 6px;
	overflow: hidden;
	background: rgba(0, 0, 0, 0.2);
}

.wbbShopProductCard__media img {
	display: block;
	width: 100%;
	height: 180px;
	object-fit: cover;
}

.wbbShopProductCard__footer {
	margin-top: auto;
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 1rem;
	padding-top: 1rem;
	border-top: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.1));
}

.wbbShopProductCard__price {
	margin: 0;
	font-size: 1.2rem;
	font-weight: 700;
}

.wbbShopProductCard__actions {
	flex-shrink: 0;
}

.wbbShopProductCard__actions .button {
	min-width: 8.5rem;
	text-align: center;
}

.wbbShopProductDetail .wbbShopProductCover img {
	max-width: 100%;
	border-radius: 6px;
}

.wbbShopRichText {
	line-height: 1.6;
}

.wbbShopRichText p {
	margin: 0 0 1rem;
}

.wbbShopRichText ul,
.wbbShopRichText ol {
	margin: 0 0 1rem;
	padding-left: 1.5rem;
}

.wbbShopRichText h1,
.wbbShopRichText h2,
.wbbShopRichText h3 {
	margin: 1.25rem 0 0.75rem;
}

.wbbShopRichText a {
	text-decoration: underline;
}

.wbbShopPackageServerInfo {
	margin-top: 1rem;
	padding: 1rem 1.25rem;
	border-radius: 6px;
	border: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.12));
	background: rgba(0, 0, 0, 0.12);
}

.wbbShopPackageServerInfo ol {
	margin: 0.75rem 0 0;
	padding-left: 1.25rem;
}

.wbbShopPackageServerInfo li + li {
	margin-top: 0.5rem;
}

.wbbShopPackageServerInfo code {
	word-break: break-all;
}

.wbbShopBoxProductList .sidebarItemList > li {
	overflow: hidden;
}

.wbbShopBoxProductList__image {
	display: block;
	width: 48px;
	height: 48px;
}

.wbbShopBoxProductList__image img {
	display: block;
	width: 48px;
	height: 48px;
	object-fit: cover;
	border-radius: 4px;
}

.wbbShopBoxReviews .sidebarItemList > li {
	overflow: hidden;
}

.wbbShopBoxReviews .sidebarItemTitle h3 {
	margin: 0 0 0.25rem;
	font-size: 1rem;
	line-height: 1.3;
}

.wbbShopBoxReviews .sidebarItemTitle p {
	margin: 0.25rem 0;
}

.wbbShopRating {
	color: #f5b301;
	letter-spacing: 0.05em;
}

.wbbShopReviewList {
	list-style: none;
	margin: 1.5rem 0 0;
	padding: 0;
}

.wbbShopReviewList li {
	padding: 1rem 0;
	border-top: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.1));
}

.wbbShopReviewForm {
	margin: 1rem 0 1.5rem;
	padding: 1rem;
	border-radius: 6px;
	border: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.12));
}

.wbbShopStarPicker {
	display: flex;
	flex-wrap: wrap;
	gap: 0.5rem;
}

.wbbShopStarOption {
	cursor: pointer;
}

.wbbShopStarOption input {
	position: absolute;
	opacity: 0;
	pointer-events: none;
}

.wbbShopStarLabel {
	display: inline-block;
	padding: 0.35rem 0.6rem;
	border-radius: 4px;
	border: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.2));
	color: #f5b301;
	font-size: 1rem;
	line-height: 1;
	transition: background-color 0.15s ease, border-color 0.15s ease;
}

.wbbShopStarOption:hover .wbbShopStarLabel,
.wbbShopStarOption input:focus-visible + .wbbShopStarLabel,
.wbbShopStarOption input:checked + .wbbShopStarLabel {
	background: rgba(245, 179, 1, 0.15);
	border-color: #f5b301;
}

.wbbShopReactions {
	margin-top: 1.5rem;
	padding-top: 1rem;
	border-top: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.1));
}

.wbbShopReactions.entry__footer {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
}

.wbbShopReactions .entry__footerButtons {
	margin-left: auto;
}

.wbbShopProductTabs {
	margin-top: 1.5rem;
}

.wbbShopReviewTabHeader {
	display: flex;
	justify-content: flex-end;
	margin-bottom: 1rem;
}

.wbbShopVersionList {
	list-style: none;
	margin: 0;
	padding: 0;
}

.wbbShopVersionList li {
	padding: 0.5rem 0;
	border-bottom: 1px solid var(--wcfContentBorderInner, rgba(255, 255, 255, 0.1));
}
</style>
