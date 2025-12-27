# WooCommerce Premium Carousel

![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-0073AA?style=flat-square&logo=wordpress&logoColor=white)
![WooCommerce](https://img.shields.io/badge/WooCommerce-3.0%2B-96588a?style=flat-square&logo=woocommerce&logoColor=white)
![License](https://img.shields.io/badge/License-GPL--2.0%2B-46b450?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php&logoColor=white)

A robust, premium-styled product carousel for WooCommerce. Features a modern design, flexible sorting options, and full responsiveness using SwiperJS.

## 🌟 Features

*   **Premium Design:** Built-in "Glassmorphism" effect for card styles that looks great on any background.
*   **Fully Responsive:** optimized for Mobile, Tablet, and Desktop.
*   **Flexible Sorting:** Order products by Total Sales (Best Sellers), Price, Date, or Randomly.
*   **Smart Filtering:** Filter by Category or show only **Free Products**.
*   **Sale Badges:** Automatically highlights products on sale.
*   **Zero Bloat:** Lightweight implementation using the industry-standard SwiperJS library.

## Installation

1.  Download the `wc-product-carousel-premium` folder.
2.  Upload it to your WordPress site via FTP to the `/wp-content/plugins/` directory, or zip the folder and upload it via **Plugins > Add New > Upload Plugin**.
3.  Activate the plugin through the 'Plugins' menu in WordPress.

## Usage

Use the shortcode `[wpc_carousel]` in any Page, Post, or Text Widget.

### Basic Examples

**Show latest 10 products:**
```shortcode
[wpc_carousel]
```

**Show top 8 best-selling products:**
```shortcode
[wpc_carousel limit="8" orderby="sales"]
```

**Show products from 'Hoodies' category:**
```shortcode
[wpc_carousel category="hoodies"]
```

### Advanced Filtering

**Filter by Tag:**
```shortcode
[wpc_carousel tag="featured"]
```

**Show only FREE products:**
```shortcode
[wpc_carousel free_only="true"]
```

**Show cheap products first (Price Low to High):**
```shortcode
[wpc_carousel orderby="price" order="ASC"]
```

## Shortcode Attributes

| Attribute | Description | Default | Example |
| :--- | :--- | :--- | :--- |
| `limit` | Total products to display | `10` | `limit="12"` |
| `columns` | Columns to show on Desktop | `4` | `columns="3"` |
| `orderby` | Sort by: `date`, `price`, `sales`, `rand`, `title` | `date` | `orderby="sales"` |
| `order` | Order direction: `ASC` or `DESC` | `DESC` | `order="ASC"` |
| `category` | Filter by Category Slug | `''` | `category="summer-collection"` |
| `tag` | Filter by Product Tag Slug | `''` | `tag="featured"` |
| `free_only` | Show only free products (`true`/`false`) | `false` | `free_only="true"` |

## Requirements

*   WordPress 5.0+
*   WooCommerce 3.0+

## Author

**Tomás Hoyos**
