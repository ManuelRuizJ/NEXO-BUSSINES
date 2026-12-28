export interface User {
    id: number;
    name: string;
    email: string;
    email_verified_at?: string;
}

export interface BusinessSummary {
    id: number;
    name: string;
    slug: string;
}

export interface Business extends BusinessSummary {
    tracks_inventory: boolean;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
    currentBusiness: Business | null;
    businesses: BusinessSummary[];
};