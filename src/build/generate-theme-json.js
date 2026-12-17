// generate-theme-json.js
// Node.js script to parse CSS custom-property tokens and generate theme.json
// for the WordPress block editor.
//
// Usage:
//   pnpm run generate-theme-json
//
// Reads the :root custom properties from src/css/tokens.css and generates
// theme.json with a color palette and font sizes for Gutenberg.
//
// Looks for:
// - Color variables: --col-* (excluding aliases like --col-primary that just
//   point at another color — only "real" palette colors get listed)
// - Font size variables: --fs-*

const fs = require('fs');
const path = require('path');
const { readTokensFromFile } = require('./read-tokens');

const brandsDir = path.join(__dirname, '../../brands');

const tokensFile = path.join(__dirname, '../css/tokens.css');
const themeJsonFile = path.join(__dirname, '../../theme.json');

function buildThemeJson(tokens) {
	// Palette colors: --col-{slug} whose value is a literal color, not a
	// var() alias (aliases like --col-primary: var(--col-blue-700) point at
	// one of the literal ones, so they'd just be a duplicate palette entry).
	const colors = Object.entries(tokens)
		.filter(([key, value]) => key.startsWith('col-') && !value.startsWith('var('))
		.map(([key, value]) => ({
			name: key.replace('col-', ''),
			slug: key.replace('col-', ''),
			color: value,
		}));

	const fontSizes = Object.entries(tokens)
		.filter(([key]) => key.startsWith('fs-'))
		.map(([key, value]) => {
			const slug = key.replace('fs-', '');
			return { name: slug, slug, size: value };
		});

	return {
		version: 2,
		settings: {
			appearanceTools: true,
			color: {
				defaultPalette: false,
				palette: colors.map((color) => ({ ...color, origin: 'theme' })),
			},
			typography: { fontSizes },
		},
	};
}

/**
 * Brand overrides: brands/<brand>/brand.css re-declares semantic tokens.
 * Each brand gets its own brands/<brand>/theme.json (palette + font sizes
 * merged over the base tokens); inc/brand.php layers the active one onto
 * the root theme.json at runtime via wp_theme_json_data_theme.
 */
function buildBrands(baseTokens) {
	if (!fs.existsSync(brandsDir)) return;
	fs.readdirSync(brandsDir, { withFileTypes: true })
		.filter((d) => d.isDirectory() && fs.existsSync(path.join(brandsDir, d.name, 'brand.css')))
		.forEach((d) => {
			const brandTokens = readTokensFromFile(path.join(brandsDir, d.name, 'brand.css'));
			const merged = { ...baseTokens, ...brandTokens };
			fs.writeFileSync(path.join(brandsDir, d.name, 'theme.json'), JSON.stringify(buildThemeJson(merged), null, 2));
			console.log(`brands/${d.name}/theme.json generated.`);
		});
}

function main() {
	if (!fs.existsSync(tokensFile)) {
		console.error('Tokens file not found:', tokensFile);
		process.exit(1);
	}
	const tokens = readTokensFromFile(tokensFile);
	const themeJson = buildThemeJson(tokens);
	fs.writeFileSync(themeJsonFile, JSON.stringify(themeJson, null, 2));
	console.log('theme.json generated successfully.');
	buildBrands(tokens);
}

main();
