import api from '@/services/ApiClient';

export type DictionaryType = 'symptoms' | 'triggers' | 'meds';

export interface AdminDictionaryTranslation {
    id?: number;
    locale: string;
    name: string;
    description: string | null;
}

export interface AdminDictionaryEntity {
    id: number;
    code: string;
    translations: AdminDictionaryTranslation[];
    created_at: string | null;
    updated_at: string | null;
}

export type AdminDictionaries = Record<DictionaryType, AdminDictionaryEntity[]>;

export interface DictionaryEntityPayload {
    code: string;
    translations: Record<string, {name: string; description: string | null}>;
}

const BASE_URL = '/api/v1/admin/migraine-diary/dictionaries';

export async function getAdminDictionaries(): Promise<AdminDictionaries> {
    const response = await api.get<{data: AdminDictionaries}>(BASE_URL);
    return response.data.data;
}

export async function saveDictionaryEntity(type: DictionaryType, payload: DictionaryEntityPayload, id?: number): Promise<void> {
    const url = `${BASE_URL}/${type}${id ? `/${id}` : ''}`;
    if (id) await api.patch(url, payload);
    else await api.post(url, payload);
}

export async function deleteDictionaryEntity(type: DictionaryType, id: number): Promise<void> {
    await api.delete(`${BASE_URL}/${type}/${id}`);
}
