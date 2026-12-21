// Links and contact details for the website.
// This is mock data. Later, the CMS will provide it.

// These interfaces describe the shape of each kind of item.
export interface NavItem {
    label: string;
    href: string;
    hasChildren?: boolean; // optional: true when the link has a dropdown
}

export interface ServiceLink {
    label: string;
    href: string;
    text: string; // short description shown in the dropdown
}

export interface SimpleLink {
    label: string;
    href: string;
}

export interface ContactInfo {
    address: string;
    phone: string;
    email: string;
    hours: string;
}

// Links in the main menu (header)
export const mainNav: NavItem[] = [
    { label: 'Home', href: '/' },
    { label: 'Shop', href: '/shop' },
    { label: 'Printing Services', href: '/services', hasChildren: true },
    { label: 'Our Projects', href: '/projects' },
    { label: 'About Us', href: '/about' },
    { label: 'Contact', href: '/contact' },
];

// The items inside the "Printing Services" dropdown
export const serviceLinks: ServiceLink[] = [
    { label: 'T-Shirt Printing', href: '/services/t-shirt-printing', text: 'Custom designs and event shirts' },
    { label: 'Mug Printing', href: '/services/mug-printing', text: 'Personalized and gift mugs' },
    { label: 'Document Printing', href: '/services/document-printing', text: 'School and office documents' },
    { label: 'Flyers and Posters', href: '/services/flyers-posters', text: 'Flyers, posters, and invitations' },
];

// Account links (used in the footer)
export const footerAccountLinks: SimpleLink[] = [
    { label: 'Sign in', href: '/login' },
    { label: 'Register', href: '/register' },
    { label: 'My orders', href: '/account/orders' },
    { label: 'Cart', href: '/cart' },
];

// PLACEHOLDERS only. Replace with the business's real details.
export const contactInfo: ContactInfo = {
    address: 'Shop address (add later)',
    phone: '+63 000 000 0000',
    email: 'fabandbric.clothing@gmail.com',
    hours: 'Opening hours (add later)',
};

// Social media links. '#' is a placeholder until real links exist.
export const socialLinks: SimpleLink[] = [
    { label: 'Facebook', href: '#' },
    { label: 'Instagram', href: '#' },
    { label: 'TikTok', href: '#' },
];
