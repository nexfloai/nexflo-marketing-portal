# Nexflo WordPress Theme

A complete WordPress theme for Nexflo - The Agent Systems Company. Features GitHub-minimal design, terminal animations, performance dashboards, and comprehensive SEO optimization.

## Theme Features

### Design & User Experience
- **GitHub-Minimal Aesthetic:** Clean, professional design inspired by GitHub's interface
- **Terminal Integration:** Interactive terminal elements with typing animations
- **Performance Dashboard:** Real-time metrics display with counter animations
- **Responsive Design:** Optimized for desktop, tablet, and mobile devices
- **Fast Loading:** Optimized CSS and JavaScript for maximum performance

### SEO & Marketing
- **Complete SEO Optimization:** Meta tags, schema markup, and technical SEO
- **Lead Capture Forms:** Professional contact forms with validation
- **Conversion Optimization:** Strategic CTAs and conversion elements throughout
- **Content Templates:** Ready-to-use blog post and page content

### WordPress Integration
- **Custom Post Types:** Case studies and services
- **Widget Areas:** Flexible footer widget areas
- **Navigation Menus:** Primary and footer menu support
- **Performance Optimized:** Clean, efficient code

## Installation Instructions

### Step 1: Upload Theme Files

1. **Via WordPress Admin (Recommended):**
   - Zip the entire `nexflo-wordpress-theme` folder
   - Go to WordPress Admin > Appearance > Themes
   - Click "Add New" > "Upload Theme"
   - Select the zip file and click "Install Now"
   - Click "Activate" once installed

2. **Via FTP:**
   - Upload the `nexflo-wordpress-theme` folder to `/wp-content/themes/`
   - Go to WordPress Admin > Appearance > Themes
   - Find "Nexflo" and click "Activate"

### Step 2: Configure WordPress Settings

1. **Site Identity:**
   - Go to Appearance > Customize > Site Identity
   - Set Site Title: "Nexflo"
   - Set Tagline: "The Agent Systems Company"
   - Upload your logo and site icon

2. **Homepage Setup:**
   - Go to Settings > Reading
   - Select "A static page" for front page displays
   - Create a new page titled "Homepage" and set it as the front page
   - Create a new page titled "Blog" and set it as the posts page

3. **Permalinks:**
   - Go to Settings > Permalinks
   - Select "Post name" structure
   - Click "Save Changes"

### Step 3: Create Required Pages

Create these pages in WordPress Admin > Pages > Add New:

1. **Homepage** (set as front page)
   - Title: "Homepage"
   - Content: Leave blank (handled by template)

2. **About**
   - Title: "About"
   - Slug: "about"
   - Content: Leave blank (handled by template)

3. **Solutions**
   - Title: "Solutions"
   - Slug: "solutions"
   - Content: Leave blank (handled by template)

4. **Contact**
   - Title: "Contact"
   - Slug: "contact"
   - Content: Leave blank (handled by template)

### Step 4: Set Up Navigation Menus

1. Go to Appearance > Menus
2. Create a new menu called "Primary Menu"
3. Add pages in this order:
   - Home (link to homepage)
   - About
   - Solutions
   - Blog
   - Get Started (link to Contact page)
4. Assign to "Primary Menu" location
5. Save the menu

### Step 5: Configure Contact Form

The contact form is built into the theme and automatically handles submissions. To receive emails:

1. Ensure your WordPress admin email is set correctly (Settings > General)
2. Test the contact form to verify email delivery
3. Consider installing an SMTP plugin if emails aren't being delivered

### Step 6: Add Content

Use the provided `CONTENT_TEMPLATES.md` file to:

1. Create blog posts using the sample content
2. Set up categories and tags
3. Add any additional pages needed

## Theme Customization

### Colors and Branding

The theme uses CSS custom properties for easy customization. Edit the `:root` section in `style.css`:

```css
:root {
    --primary-bg: #ffffff;
    --secondary-bg: #f6f8fa;
    --text-primary: #24292f;
    --text-secondary: #656d76;
    --accent-color: #2da44e;
    --border-color: #d0d7de;
}
```

### Performance Metrics

Update performance metrics in `functions.php` by modifying the `nexflo_get_performance_metrics()` function.

### Terminal Commands

Customize terminal commands and responses in `functions.php` by modifying the `nexflo_get_terminal_commands()` function.

## File Structure

```
nexflo-wordpress-theme/
├── style.css                 # Main stylesheet with theme header
├── functions.php            # WordPress functions and setup
├── index.php               # Homepage template
├── header.php              # Header template
├── footer.php              # Footer template
├── single.php              # Single post template
├── archive.php             # Archive template
├── page-about.php          # About page template
├── page-solutions.php      # Solutions page template
├── page-contact.php        # Contact page template
├── assets/
│   ├── js/
│   │   ├── terminal.js     # Terminal animations
│   │   └── main.js         # Main JavaScript
│   └── css/                # Additional stylesheets (if needed)
├── template-parts/
│   └── performance-dashboard.php  # Dashboard component
├── CONTENT_TEMPLATES.md    # Ready-to-use content
└── README.md              # This file
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- iOS Safari (12+)
- Android Chrome (latest)

## Performance Features

- Optimized CSS with minimal external dependencies
- Efficient JavaScript with intersection observers
- Lazy loading for images
- Minified and compressed assets
- Schema markup for SEO
- Clean HTML markup

## SEO Features

- Complete meta tag optimization
- Schema.org structured data
- Open Graph and Twitter Card support
- Optimized permalink structure
- XML sitemap integration
- Robots.txt optimization

## Security Features

- WordPress security best practices
- CSRF protection on forms
- Input sanitization and validation
- Secure file permissions
- No external dependencies that could introduce vulnerabilities

## Support and Maintenance

For theme support or customization requests, contact the development team.

### Common Issues

**Terminal animations not working:**
- Ensure JavaScript is enabled
- Check browser console for errors
- Verify jQuery is loaded

**Contact form not sending emails:**
- Check WordPress admin email settings
- Install an SMTP plugin
- Verify hosting email configuration

**Styling issues:**
- Clear any caching plugins
- Check for conflicting plugins
- Verify theme files uploaded correctly

## Updates and Changelog

### Version 1.0
- Initial release
- GitHub-minimal design implementation
- Terminal animation system
- Performance dashboard
- Complete SEO optimization
- Responsive design
- Contact form integration

---

**Theme developed for Nexflo - The Agent Systems Company**

Automate More • Close Faster • Grow Smarter
