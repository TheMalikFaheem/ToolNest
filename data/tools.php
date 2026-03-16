<?php
/**
 * ToolNest - Tools Data
 * 
 * Static array of all listed tools.
 * Each tool has: id, name, slug, category_slug, short_description,
 * full_description, features (array), image, featured (bool).
 * Add or edit tools here — no database required.
 */

$tools = [
    // ─── Image Tools ──────────────────────────────────────
    [
        'id'                => 1,
        'name'              => 'Image Resizer',
        'slug'              => 'image-resizer',
        'category_slug'     => 'image-tools',
        'short_description' => 'Quickly resize any image to exact dimensions or percentages online.',
        'full_description'  => 'Image Resizer lets you change the width and height of any image in seconds. Upload a JPEG, PNG, or WebP file, choose your target dimensions or scale by percentage, and download the perfectly resized result. Ideal for social media posts, website banners, email headers, and print-ready graphics. The tool preserves aspect ratio by default, but you can override it for custom crops. No registration or software installation required — everything runs right in your browser.',
        'features'          => [
            'Supports JPEG, PNG, WebP, and GIF formats',
            'Resize by exact pixels or percentage',
            'Maintain or override aspect ratio',
            'Batch resize multiple images at once',
            'Instant preview before download'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],
    [
        'id'                => 2,
        'name'              => 'Background Remover',
        'slug'              => 'background-remover',
        'category_slug'     => 'image-tools',
        'short_description' => 'Remove image backgrounds automatically with AI-powered precision.',
        'full_description'  => 'Background Remover uses advanced edge-detection algorithms to separate the foreground subject from the background of any photo. Upload your image and get a clean, transparent-background PNG in seconds. Perfect for product photography, profile pictures, marketing materials, and graphic design projects. The tool handles complex edges like hair, fur, and semi-transparent objects with impressive accuracy.',
        'features'          => [
            'AI-powered automatic background detection',
            'Transparent PNG output',
            'Works with complex edges and fine details',
            'No signup or software required',
            'Download in high resolution'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],

    // ─── Text Tools ───────────────────────────────────────
    [
        'id'                => 3,
        'name'              => 'Word Counter',
        'slug'              => 'word-counter',
        'category_slug'     => 'text-tools',
        'short_description' => 'Count words, characters, sentences, and paragraphs in real time.',
        'full_description'  => 'Word Counter is a simple yet powerful text analysis tool. Paste or type your text and instantly see the word count, character count (with and without spaces), sentence count, paragraph count, and estimated reading time. Great for writers, students, bloggers, and anyone who needs to meet a specific word limit. The tool also highlights keyword density to help with SEO optimization.',
        'features'          => [
            'Real-time word and character counting',
            'Sentence and paragraph detection',
            'Estimated reading time',
            'Keyword density analysis',
            'Works with any language'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],
    [
        'id'                => 4,
        'name'              => 'Case Converter',
        'slug'              => 'case-converter',
        'category_slug'     => 'text-tools',
        'short_description' => 'Convert text between uppercase, lowercase, title case, and more.',
        'full_description'  => 'Case Converter transforms your text into any letter case with a single click. Supports uppercase, lowercase, title case, sentence case, camelCase, PascalCase, snake_case, and kebab-case. Whether you\'re formatting headings, cleaning up data, or preparing variable names for code, this tool saves you time and ensures consistency across your text.',
        'features'          => [
            'One-click conversion between 8+ case styles',
            'Copy result to clipboard instantly',
            'Handles multi-line and paragraph input',
            'Supports special characters and Unicode',
            'No text length limits'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ],

    // ─── PDF Tools ────────────────────────────────────────
    [
        'id'                => 5,
        'name'              => 'PDF Merger',
        'slug'              => 'pdf-merger',
        'category_slug'     => 'pdf-tools',
        'short_description' => 'Combine multiple PDF files into a single document in seconds.',
        'full_description'  => 'PDF Merger allows you to combine two or more PDF documents into one unified file. Simply drag and drop your PDFs, arrange them in the desired order, and click merge. The output preserves the original formatting, fonts, and images. Perfect for assembling reports, combining scanned documents, or putting together a portfolio. Your files are processed securely and deleted automatically after download.',
        'features'          => [
            'Drag-and-drop file upload',
            'Rearrange page order before merging',
            'Preserves original quality and formatting',
            'Supports files up to 50 MB each',
            'Secure processing with auto-delete'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],
    [
        'id'                => 6,
        'name'              => 'PDF Splitter',
        'slug'              => 'pdf-splitter',
        'category_slug'     => 'pdf-tools',
        'short_description' => 'Split a large PDF into individual pages or custom page ranges.',
        'full_description'  => 'PDF Splitter lets you break apart any PDF into smaller files. Extract specific pages, split by page ranges, or separate every page into its own file. Useful when you only need a few pages from a large document, or when you want to distribute sections of a manual or report separately. Your files stay private and are automatically cleaned up after processing.',
        'features'          => [
            'Split by individual pages or custom ranges',
            'Extract specific pages from large PDFs',
            'Preview pages before splitting',
            'Download all splits as a ZIP archive',
            'Works with password-free PDFs'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ],

    // ─── Developer Tools ──────────────────────────────────
    [
        'id'                => 7,
        'name'              => 'JSON Formatter',
        'slug'              => 'json-formatter',
        'category_slug'     => 'developer-tools',
        'short_description' => 'Beautify, validate, and minify JSON data with syntax highlighting.',
        'full_description'  => 'JSON Formatter is an essential developer tool that takes raw or minified JSON and presents it in a clean, indented, syntax-highlighted view. Paste your JSON string and instantly see it formatted with proper indentation. The tool also validates your JSON structure and highlights errors with line numbers. Toggle between beautified and minified views, and copy the result to your clipboard with one click.',
        'features'          => [
            'Beautify and minify JSON with one click',
            'Syntax highlighting with color-coded keys/values',
            'Real-time validation with error line numbers',
            'Collapsible tree view for nested objects',
            'Copy formatted output to clipboard'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],
    [
        'id'                => 8,
        'name'              => 'CSS Minifier',
        'slug'              => 'css-minifier',
        'category_slug'     => 'developer-tools',
        'short_description' => 'Minify CSS code to reduce file size and improve page load speed.',
        'full_description'  => 'CSS Minifier strips unnecessary whitespace, comments, and redundant code from your stylesheets to produce the smallest possible file. Paste your CSS, click minify, and get a production-ready output that loads faster and saves bandwidth. The tool also reports the compression ratio so you can see exactly how much space you saved. Supports CSS3 features including custom properties, media queries, and keyframe animations.',
        'features'          => [
            'Remove whitespace, comments, and redundant code',
            'Shows compression ratio and bytes saved',
            'Handles CSS3, custom properties, and media queries',
            'One-click copy to clipboard',
            'Preserves functional CSS accuracy'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ],

    // ─── Calculators ──────────────────────────────────────
    [
        'id'                => 9,
        'name'              => 'BMI Calculator',
        'slug'              => 'bmi-calculator',
        'category_slug'     => 'calculators',
        'short_description' => 'Calculate your Body Mass Index and check your health category.',
        'full_description'  => 'BMI Calculator helps you determine your Body Mass Index by entering your height and weight. The tool instantly categorizes your result as underweight, normal, overweight, or obese based on WHO standards. It supports both metric (kg/cm) and imperial (lbs/inches) units. Use it to track your fitness progress, set health goals, or simply understand where you fall on the BMI scale. Remember that BMI is one of many health indicators — always consult a healthcare professional for personalized advice.',
        'features'          => [
            'Instant BMI calculation',
            'WHO health category classification',
            'Metric and imperial unit support',
            'Visual BMI scale indicator',
            'Health tips based on your result'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],
    [
        'id'                => 10,
        'name'              => 'Loan Calculator',
        'slug'              => 'loan-calculator',
        'category_slug'     => 'calculators',
        'short_description' => 'Estimate monthly payments, interest, and total cost for any loan.',
        'full_description'  => 'Loan Calculator provides a clear breakdown of your monthly payment, total interest paid, and overall cost for personal loans, mortgages, car loans, and more. Enter the loan amount, interest rate, and term length to see an instant amortization summary. The tool also generates a payment schedule table showing how much of each payment goes toward principal vs. interest over the life of the loan.',
        'features'          => [
            'Monthly payment estimation',
            'Total interest and cost breakdown',
            'Amortization schedule table',
            'Supports various loan types',
            'Adjustable term and rate inputs'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ],
    [
        'id'                => 11,
        'name'              => 'Percentage Calculator',
        'slug'              => 'percentage-calculator',
        'category_slug'     => 'calculators',
        'short_description' => 'Find percentages, percentage changes, and ratios quickly.',
        'full_description'  => 'Percentage Calculator handles all common percentage problems: "What is X% of Y?", "X is what percent of Y?", and "What is the percentage change from X to Y?". Simply enter your numbers and get instant, accurate results. The tool also includes a tip calculator mode and a discount calculator for shopping. Clean, simple, and fast — perfect for students, shoppers, and professionals.',
        'features'          => [
            'Three calculation modes',
            'Percentage increase/decrease detection',
            'Built-in tip and discount calculators',
            'Step-by-step formula display',
            'Instant results with no page reload'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ],

    // ─── Converters ───────────────────────────────────────
    [
        'id'                => 12,
        'name'              => 'Unit Converter',
        'slug'              => 'unit-converter',
        'category_slug'     => 'converters',
        'short_description' => 'Convert between units of length, weight, temperature, and more.',
        'full_description'  => 'Unit Converter is a versatile tool that handles conversions across multiple measurement categories: length, weight, volume, temperature, speed, area, and data storage. Select a category, choose your source and target units, enter the value, and see the result instantly. The tool covers both metric and imperial systems and includes commonly used conversions for cooking, science, engineering, and everyday life.',
        'features'          => [
            'Covers 7+ measurement categories',
            'Metric and imperial support',
            'Real-time conversion as you type',
            'Swap source and target units with one click',
            'Includes common conversion quick-picks'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => true
    ],
    [
        'id'                => 13,
        'name'              => 'Color Converter',
        'slug'              => 'color-converter',
        'category_slug'     => 'converters',
        'short_description' => 'Convert colors between HEX, RGB, HSL, and CMYK formats.',
        'full_description'  => 'Color Converter lets designers and developers translate colors between popular formats including HEX, RGB, RGBA, HSL, HSLA, and CMYK. Enter a color value in any supported format and see all other representations instantly. The tool includes a live color preview swatch, a contrast checker against black and white backgrounds, and a one-click copy feature for each format. Ideal for web design, print preparation, and design system documentation.',
        'features'          => [
            'Supports HEX, RGB, RGBA, HSL, HSLA, CMYK',
            'Live color preview swatch',
            'Contrast accessibility checker',
            'One-click copy for every format',
            'Detects and corrects invalid color values'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ],
    [
        'id'                => 14,
        'name'              => 'Temperature Converter',
        'slug'              => 'temperature-converter',
        'category_slug'     => 'converters',
        'short_description' => 'Convert temperatures between Celsius, Fahrenheit, and Kelvin.',
        'full_description'  => 'Temperature Converter provides instant, accurate conversions between Celsius, Fahrenheit, and Kelvin scales. Enter a value in one unit and immediately see results in all others. The tool includes a visual thermometer gauge, quick-reference tables for common temperatures (water boiling/freezing, body temperature), and the underlying conversion formulas for educational use.',
        'features'          => [
            'Celsius, Fahrenheit, and Kelvin support',
            'Visual thermometer indicator',
            'Quick-reference temperature table',
            'Shows conversion formulas',
            'Real-time results as you type'
        ],
        'image'             => 'placeholder-tool.jpg',
        'featured'          => false
    ]
];
