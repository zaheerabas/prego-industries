<?php
/**
 * SEO copy library for top-level product lines.
 * kw   = primary keyword phrase (used in titles/metas)
 * aud  = who buys it
 * fab  = typical fabrics / materials
 * deco = decoration & finishing options
 * intro/body = hand-written category copy
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function prego_seo_lines() {
	return array(
		'casual wear' => array(
			'kw' => 'custom streetwear & casual wear manufacturer', 'aud' => 'clothing brands, streetwear labels and retailers',
			'fab' => '240–500 gsm cotton fleece, French terry, single jersey and pique', 'deco' => 'screen and puff print, DTF, DTG, embroidery, rhinestones, acid wash and distressing',
			'intro' => 'Hoodies, sweatshirts, T-shirts, tracksuits, joggers, polos and denim made to order for streetwear labels and retailers. Heavyweight fabrics, oversized and boxy fits, and every finish your collection needs.',
			'body' => 'Our casual wear line covers the core of most clothing brands: pullover and zip hoodies, crewneck sweatshirts, oversized and boxy T-shirts, two-piece tracksuits and windbreaker sets, joggers, polo shirts and denim. Garments are cut from heavyweight cotton fleece and French terry or lighter jersey and pique, then finished with puff print, DTF, embroidery, rhinestones, acid wash or vintage distressing. Start from a catalog style or send your own tech pack; we sample first and run bulk with your neck labels, hang tags and packaging.',
		),
		'sports wear' => array(
			'kw' => 'custom team uniform manufacturer', 'aud' => 'clubs, schools, leagues and teamwear brands',
			'fab' => 'breathable polyester mesh, interlock and moisture-wicking performance knits', 'deco' => 'full sublimation, tackle twill, heat transfer and embroidery',
			'intro' => 'Soccer, basketball, American football, baseball, rugby, ice hockey, volleyball, tennis, cycling and martial-arts uniforms — fully sublimated or tackle twill, with names and numbers for every player.',
			'body' => 'We manufacture complete team kits for clubs, schools, leagues and teamwear brands. Jerseys and shorts are made from breathable, quick-dry polyester mesh and interlock and decorated with full-dye sublimation that never cracks or fades, or with tackle twill and heat-transfer numbers. Send your design or choose a template, approve a sample, and receive a size-run order with individual player names and numbers. Uniform MOQs are low, so even a single team can order.',
		),
		'jackets' => array(
			'kw' => 'custom jacket manufacturer', 'aud' => 'fashion brands, schools, clubs and corporate buyers',
			'fab' => 'nylon, polyester taffeta, softshell, melton wool, denim and genuine leather', 'deco' => 'chenille and embroidered patches, appliqué, screen print and woven labels',
			'intro' => 'Varsity, puffer, bomber, softshell, windbreaker and denim jackets built to your spec — from chenille-patched letterman jackets to lightweight shells and insulated puffers.',
			'body' => 'Our jacket workshop produces varsity and letterman jackets with chenille patches, insulated puffer jackets and vests, bomber and coach jackets, waterproof softshells, windbreakers and denim jackets for men and women. Choose the shell fabric, lining, fill weight, trims and branding; we match colours to your Pantone references and finish with your labels. Ideal for fashion collections, schools, sports clubs and corporate outerwear programmes.',
		),
		'fitness wear' => array(
			'kw' => 'custom gym wear & activewear manufacturer', 'aud' => 'gym brands, fitness studios and activewear labels',
			'fab' => '4-way stretch nylon-spandex, polyester-elastane and seamless knits', 'deco' => 'sublimation, silicone print, reflective print and heat-transfer logos',
			'intro' => 'Leggings, sports bras, yoga sets, rash guards, compression shorts and gym tank tops in four-way stretch performance fabrics — private label for gym and activewear brands.',
			'body' => 'Prego Industries makes activewear for gym brands, studios and athleisure labels: squat-proof leggings, supportive sports bras, matching yoga sets, compression shorts, rash guards and tank tops. We work with four-way stretch nylon-spandex and polyester-elastane fabrics that wick moisture and hold their shape, with flatlock seams and hidden pockets on request. Logos can be silicone-printed, heat-transferred or sublimated, and every piece ships with your own labels and polybags.',
		),
		"men's shorts" => array(
			'kw' => 'custom shorts manufacturer', 'aud' => 'streetwear brands, gyms and retailers',
			'fab' => 'cotton fleece, French terry, denim, nylon and polyester mesh', 'deco' => 'puff print, sublimation, embroidery and acid wash',
			'intro' => 'Fleece, mesh, cargo, denim and sublimated shorts for men — streetwear staples and training shorts made with your branding.',
			'body' => 'Our shorts range covers fleece and French terry sweat shorts, mesh basketball-style shorts, cargo shorts, denim and acid-wash jean shorts, and all-over sublimated designs. Choose inseam length, waistband, pockets and fabric weight, then add puff print, embroidery or sublimation. Popular with streetwear brands for matching sets and with gyms and teams for training kits.',
		),
		'accessories' => array(
			'kw' => 'custom caps, beanies & socks manufacturer', 'aud' => 'brands, teams and promotional buyers',
			'fab' => 'cotton twill, acrylic knit, polyester, cotton-spandex and silk satin', 'deco' => '3D and flat embroidery, woven patches, jacquard knit and printing',
			'intro' => 'Baseball caps, trucker hats, bucket hats, beanies, socks, balaclavas, elbow sleeves and silk scarves — the accessories that complete a collection or team kit.',
			'body' => 'Complete your brand with custom accessories: structured and unstructured baseball caps, trucker and bucket hats, knitted beanies, crew and sports socks, balaclavas, elbow sleeves and printed silk satin scarves. Logos can be embroidered in 3D or flat stitch, woven into jacquard or applied as patches. Accessories are an easy add-on to apparel orders and are popular as merchandise and team kit extras.',
		),
		'swim wear' => array(
			'kw' => 'custom swimwear manufacturer', 'aud' => 'swimwear labels and resort boutiques',
			'fab' => 'chlorine-resistant nylon-spandex and recycled polyester-elastane', 'deco' => 'all-over sublimation print and custom hardware',
			'intro' => 'Bikini sets, one-piece swimsuits and swimwear made in chlorine-resistant stretch fabrics with all-over prints.',
			'body' => 'We produce bikinis, one-piece swimsuits and coordinated swim sets for swimwear labels and boutiques. Fabrics are soft, chlorine-resistant nylon-spandex blends with full linings, and prints are sublimated edge to edge for vivid colour. Choose cuts, straps, padding and hardware, and we finish with your branded labels and swing tags.',
		),
		'leather products' => array(
			'kw' => 'leather jacket & leather goods manufacturer', 'aud' => 'fashion brands, motorcycle clubs and retailers',
			'fab' => 'genuine cowhide, sheepskin, goatskin and buffalo leather', 'deco' => 'embossing, embroidery, studs, lacing and custom hardware',
			'intro' => 'Leather jackets, biker vests, belts, shorts and leather garments cut from genuine cowhide, sheepskin and goatskin in our Sialkot workshop.',
			'body' => 'Sialkot is known worldwide for leather craftsmanship, and our leather department produces biker and fashion jackets, motorcycle club vests, belts, shorts, skirts and accessories. We work with genuine cowhide, sheepskin, goatskin and buffalo leather in a range of finishes, and add embossing, embroidery, studs, lacing and branded hardware. Every hide is selected and inspected before cutting.',
		),
		'fishing wear' => array(
			'kw' => 'custom fishing shirt manufacturer', 'aud' => 'fishing brands, tournaments and outdoor retailers',
			'fab' => 'UPF 50+ quick-dry polyester and stretch performance knit', 'deco' => 'full sublimation and printed hood linings',
			'intro' => 'UPF 50+ fishing shirts and fishing hoodies with full-sublimation designs for tournaments, charter crews and outdoor brands.',
			'body' => 'Our performance fishing shirts and hoodies protect anglers from sun and heat: UPF 50+ quick-dry polyester, vented backs, thumb loops and face-cover hoods. Designs are fully sublimated, so you can print sponsor logos, camo patterns and artwork across the whole garment. Popular with fishing brands, tournaments and charter crews.',
		),
		'boxing mma' => array(
			'kw' => 'boxing gloves & MMA shorts manufacturer', 'aud' => 'fight-gear brands, gyms and martial-arts clubs',
			'fab' => 'genuine and synthetic leather, satin, polyester and stretch twill', 'deco' => 'embroidery, sublimation, screen print and custom moulding',
			'intro' => 'Boxing gloves, focus pads, MMA and Muay Thai shorts made for fight-gear brands, gyms and martial-arts clubs.',
			'body' => 'We manufacture fight gear for brands and gyms: boxing gloves in leather and synthetic leather, focus mitts and pads, and MMA, Muay Thai and boxing shorts in satin and stretch fabrics. Choose padding, closure, colours and branding — embroidered, printed or sublimated — and we produce samples before bulk.',
		),
		'masonic regalia products' => array(
			'kw' => 'masonic regalia & apron manufacturer', 'aud' => 'lodges, chapters and regalia suppliers',
			'fab' => 'lambskin, velvet, satin and bullion wire', 'deco' => 'hand embroidery, gold and silver bullion work, fringe and tassels',
			'intro' => 'Hand-embroidered Masonic aprons, collars and regalia for Blue Lodge, Royal Arch Chapter and other degrees.',
			'body' => 'Our embroidery artisans make Masonic regalia to traditional patterns: Blue Lodge and Chapter aprons, collars, cuffs and jewels, finished with gold and silver bullion wire, fringe and tassels. We produce standard designs and fully custom pieces for lodges, chapters and regalia suppliers.',
		),
		'scrub set' => array(
			'kw' => 'custom medical scrubs manufacturer', 'aud' => 'clinics, hospitals and healthcare apparel brands',
			'fab' => 'four-way stretch polyester-rayon-spandex and poly-cotton twill', 'deco' => 'embroidered logos and name personalisation',
			'intro' => 'Medical scrub sets in comfortable four-way stretch fabrics for clinics, hospitals and healthcare apparel brands.',
			'body' => 'We produce scrub tops and pants for healthcare teams and uniform brands: soft four-way stretch fabrics, jogger and straight-leg pants, multiple utility pockets and colour-matched sets. Add embroidered logos or staff names, and order in full size runs.',
		),
		'embroidery patches/badges' => array(
			'kw' => 'custom embroidered patch manufacturer', 'aud' => 'brands, clubs, schools and uniform suppliers',
			'fab' => 'twill, felt, chenille and bullion wire', 'deco' => 'machine and hand embroidery, chenille, woven and bullion work',
			'intro' => 'Embroidered, chenille, woven and hand-made bullion patches and badges for apparel brands, clubs and uniforms.',
			'body' => 'Patches are made in-house by our embroidery team: machine-embroidered and woven patches, chenille letters for varsity jackets, and hand-embroidered bullion badges and blazer crests. Choose backing (iron-on, sew-on or Velcro), border and size.',
		),
		'bavarian leder hosen' => array(
			'kw' => 'lederhosen manufacturer', 'aud' => 'Oktoberfest retailers and traditional-wear shops',
			'fab' => 'genuine suede and nubuck leather', 'deco' => 'traditional hand embroidery, horn buttons and suspenders',
			'intro' => 'Traditional Bavarian lederhosen for men and women in genuine suede, with hand embroidery and authentic trims.',
			'body' => 'We make authentic Bavarian lederhosen for Oktoberfest retailers and traditional-wear shops: short and knee-length styles for men and women in genuine suede and nubuck, with traditional embroidery, horn buttons and matching suspenders.',
		),
		'working wear' => array(
			'kw' => 'workwear & safety vest manufacturer', 'aud' => 'contractors, security companies and uniform suppliers',
			'fab' => 'hi-vis polyester, poly-cotton twill and breathable mesh', 'deco' => 'reflective tape, embroidery and screen print',
			'intro' => 'Hi-vis safety vests, reflective polo shirts and work vests for contractors, security teams and uniform suppliers.',
			'body' => 'Our workwear range includes high-visibility safety vests, reflective polo shirts, utility work vests and duty wear. Fabrics are hard-wearing and breathable, with reflective tape and company branding by embroidery or screen print.',
		),
		'bags' => array(
			'kw' => 'custom duffle & sports bag manufacturer', 'aud' => 'sports brands, gyms and teams',
			'fab' => 'polyester, nylon, canvas and PU leather', 'deco' => 'embroidery, screen print and PU patches',
			'intro' => 'Duffle bags, gym and sports bags made with your logo for brands, gyms and teams.',
			'body' => 'We produce gym and sports duffle bags with shoe compartments, padded straps and durable zips in polyester, nylon, canvas or PU leather, branded with embroidery, print or patches.',
		),
		'gloves' => array(
			'kw' => 'custom sports gloves manufacturer', 'aud' => 'sports brands, gyms and cycling clubs',
			'fab' => 'genuine leather, synthetic leather, neoprene and Lycra', 'deco' => 'embossed, printed and silicone logos',
			'intro' => 'Weight-lifting, baseball batting and cycling gloves in leather and performance fabrics.',
			'body' => 'Our glove line covers weight-lifting gloves with wrist support, baseball batting gloves and leather cycling gloves, with padded palms, breathable backs and your logo embossed, printed or applied in silicone.',
		),
		'women shorts' => array(
			'kw' => "custom women's shorts manufacturer", 'aud' => 'fashion and activewear brands',
			'fab' => 'cotton, denim, stretch knits and leather', 'deco' => 'embroidery, print and distressing',
			'intro' => "Women's shorts in denim, cotton and stretch fabrics for fashion and activewear labels.",
			'body' => "We make women's casual, denim and athletic shorts with your choice of fabric, rise, length and finish.",
		),
		'dance wear' => array(
			'kw' => 'custom dance & cheerleading uniform manufacturer', 'aud' => 'dance studios, cheer squads and schools',
			'fab' => 'stretch velvet, spandex, mesh and metallic fabrics', 'deco' => 'sublimation, rhinestones and appliqué',
			'intro' => 'Cheerleading uniforms, dance costumes and practice wear for studios, cheer squads and schools.',
			'body' => 'We make cheerleading uniforms, competition dance costumes and practice wear in stretch fabrics, decorated with sublimation, rhinestones and appliqué, in full team size runs.',
		),
	);
}

/** Library entry for a term (walks up to its top-level ancestor). */
function prego_seo_line_for_term( $term ) {
	$lib = prego_seo_lines();
	$t   = $term;
	while ( $t && $t->parent ) { $t = get_term( $t->parent, 'product_cat' ); }
	$key = $t ? strtolower( html_entity_decode( $t->name ) ) : '';
	return array( isset( $lib[ $key ] ) ? $lib[ $key ] : null, $t );
}
