<?php
/**
 * Card terminal illustration used in the hero when no photo is set.
 *
 * @package FernePay
 */

?>
<svg class="fp-terminal" viewBox="0 0 360 420" role="img" aria-label="<?php esc_attr_e( 'Card payment terminal', 'fernepay' ); ?>">
	<defs>
		<linearGradient id="fpTermBody" x1="0" y1="0" x2="1" y2="1">
			<stop offset="0" stop-color="#4a5258"/>
			<stop offset="1" stop-color="#23282c"/>
		</linearGradient>
		<linearGradient id="fpTermCard" x1="0" y1="0" x2="1" y2="1">
			<stop offset="0" stop-color="#1e88e5"/>
			<stop offset="1" stop-color="#0066ad"/>
		</linearGradient>
		<filter id="fpTermShadow" x="-30%" y="-20%" width="160%" height="160%">
			<feDropShadow dx="0" dy="18" stdDeviation="16" flood-color="#001a33" flood-opacity=".45"/>
		</filter>
	</defs>

	<!-- contactless waves -->
	<g fill="none" stroke="#3db54a" stroke-width="7" stroke-linecap="round" opacity=".9">
		<path d="M262 62a40 40 0 0 1 0 56"/>
		<path d="M282 46a64 64 0 0 1 0 88"/>
		<path d="M302 30a88 88 0 0 1 0 120"/>
	</g>

	<!-- card -->
	<g transform="rotate(-12 160 90)">
		<rect x="70" y="30" width="190" height="120" rx="14" fill="url(#fpTermCard)"/>
		<rect x="92" y="62" width="34" height="26" rx="5" fill="#f2c94c"/>
		<rect x="92" y="112" width="120" height="9" rx="4" fill="#fff" opacity=".7"/>
		<g transform="translate(200 52) scale(.28)" fill="#fff"><path d="M161,61.4c0,3.6-1.7,6.7-4.3,8.7l-78.5,50.3c-1.5.7-3.1,1.1-4.8,1.1-6.1,0-11-4.9-11-11v-8.3h-24.1c-1.2,0-2.2-1-2.2-2.2v-2.8c0-1.2,1-2.2,2.2-2.2h37.8c1.8,0,3.3-1.5,3.3-3.3v-16.7c0-4.2,3.4-7.6,7.6-7.6h22.2c3.7,0,6.7-3,6.7-6.7s-3-7.1-7.1-7.1h-22.3c-4-.2-7.2-3.5-7.2-7.6s3.1-7.2,7-7.5h23.2c3.7,0,6.7-3,6.7-6.7s-3-7.1-7.1-7.1H39.3c-1.2,0-2.2-1-2.2-2.2v-2.8c0-1.2,1-2.2,2.2-2.2h21v-8.3c0-6.1,4.9-11,11-11s3.9.5,5.5,1.5l79.9,51.2c2.6,2,4.3,5.2,4.3,8.7Z"/></g>
	</g>

	<!-- terminal -->
	<g filter="url(#fpTermShadow)">
		<rect x="90" y="120" width="190" height="290" rx="30" fill="url(#fpTermBody)"/>
		<rect x="112" y="144" width="146" height="96" rx="10" fill="#e9f7ec"/>
		<g transform="translate(150 162) scale(.42)"><path fill="#3db54a" d="M161,61.4c0,3.6-1.7,6.7-4.3,8.7l-78.5,50.3c-1.5.7-3.1,1.1-4.8,1.1-6.1,0-11-4.9-11-11v-8.3h-24.1c-1.2,0-2.2-1-2.2-2.2v-2.8c0-1.2,1-2.2,2.2-2.2h37.8c1.8,0,3.3-1.5,3.3-3.3v-16.7c0-4.2,3.4-7.6,7.6-7.6h22.2c3.7,0,6.7-3,6.7-6.7s-3-7.1-7.1-7.1h-22.3c-4-.2-7.2-3.5-7.2-7.6s3.1-7.2,7-7.5h23.2c3.7,0,6.7-3,6.7-6.7s-3-7.1-7.1-7.1H39.3c-1.2,0-2.2-1-2.2-2.2v-2.8c0-1.2,1-2.2,2.2-2.2h21v-8.3c0-6.1,4.9-11,11-11s3.9.5,5.5,1.5l79.9,51.2c2.6,2,4.3,5.2,4.3,8.7Z"/></g>
		<text x="185" y="228" text-anchor="middle" font-family="Poppins, Arial, sans-serif" font-size="15" font-weight="700" fill="#0066ad">APPROVED</text>

		<g fill="#5c656c">
			<rect x="116" y="262" width="38" height="24" rx="7"/><rect x="166" y="262" width="38" height="24" rx="7"/><rect x="216" y="262" width="38" height="24" rx="7"/>
			<rect x="116" y="296" width="38" height="24" rx="7"/><rect x="166" y="296" width="38" height="24" rx="7"/><rect x="216" y="296" width="38" height="24" rx="7"/>
			<rect x="116" y="330" width="38" height="24" rx="7"/><rect x="166" y="330" width="38" height="24" rx="7"/><rect x="216" y="330" width="38" height="24" rx="7"/>
		</g>
		<rect x="116" y="366" width="38" height="24" rx="7" fill="#e5484d"/>
		<rect x="166" y="366" width="38" height="24" rx="7" fill="#f2c94c"/>
		<rect x="216" y="366" width="38" height="24" rx="7" fill="#3db54a"/>
	</g>
</svg>
