export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
    flash: {
        success?: string;
        error?: string;
        [key: string]: any;
    };
};

export interface PaginatedData<T> {
    data: T[];
    current_page: number;
    first_page_url: string;
    from: number | null;
    last_page: number;
    last_page_url: string;
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
    next_page_url: string | null;
    path: string;
    per_page: number;
    prev_page_url: string | null;
    to: number | null;
    total: number;
}

export interface Organization {
    id: number;
    public_id: string;
    name: string;
    slug: string;
    description?: string;
}

export interface Category {
    id: number;
    public_id: string;
    name: string;
    slug: string;
    is_active: boolean;
}

export interface TicketType {
    id: number;
    public_id: string;
    name: string;
    description?: string;
    price: number;
    currency: string;
    capacity: number;
    reserved_quantity: number;
    sold_quantity: number;
    min_per_order: number;
    max_per_order: number;
    sales_start_at?: string;
    sales_end_at?: string;
    is_active: boolean;
    available_quantity?: number;
}

export interface Event {
    id: number;
    public_id: string;
    title: string;
    slug: string;
    summary?: string;
    description?: string;
    format: string;
    status: string;
    timezone: string;
    starts_at: string;
    ends_at: string;
    venue_name?: string;
    venue_address?: string;
    city?: string;
    banner_path?: string;
    terms?: string;
    refund_policy?: string;
    category?: Category;
    organization?: Organization;
    ticket_types?: TicketType[]; // Usually returned as ticket_types from API, but we load it as ticketTypes from Eloquent. Let's use ticketTypes
    ticketTypes?: TicketType[];
}
