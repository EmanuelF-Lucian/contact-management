import type { User } from './auth';
import type { Contact } from './contact';

export interface Category {
    id: number;
    user_id: number;
    name: string;
    contacts: Contact[];
    user: User;
    contacts_count: number;
}
