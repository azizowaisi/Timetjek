export interface User {
    id: number;
    name: string;
    email: string | null;
    personal_identity_number?: string;
    email_verified_at?: string;
}

export interface TimeEntry {
    id: number;
    user_id: number;
    clock_in: string;
    clock_out: string | null;
    gps_lat: number | null;
    gps_lng: number | null;
    note: string | null;
    created_at: string;
    updated_at: string;
}

export type PageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    auth: {
        user: User;
    };
};
