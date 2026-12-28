export type User = {
    id: number;
    school_id?: number | null;
    classroom_id?: number | null;
    name: string;
    email: string;
    identifier_number?: string | null;
    phone?: string | null;
    is_internal?: boolean;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    school?: {
        id: number;
        name: string;
        is_host: boolean;
    } | null;
    classroom?: {
        id: number;
        name: string;
    } | null;
    created_at: string;
    updated_at: string;
    [key: string]: unknown;
};

export type Auth = {
    user: User;
    roles: string[];
    permissions: string[];
};

export type Passkey = {
    id: number;
    name: string;
    authenticator: string | null;
    created_at_diff: string;
    last_used_at_diff: string | null;
};

export type TwoFactorConfigContent = {
    title: string;
    description: string;
    buttonText: string;
};
