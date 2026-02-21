import type { User } from './auth';

export interface Contact {
    id: number;
    user_id: number;
    category_id: number;
    first_name: string;
    last_name: string;
    email: string;
    phone: string;
    address: string;
    company: string;
    category: { id: number; name: string };
    user: User;
    avatar: string;
}
