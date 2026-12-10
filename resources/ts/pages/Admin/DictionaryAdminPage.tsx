import {useCallback, useEffect, useMemo, useState, type FormEvent} from 'react';
import {Pencil, Plus, Trash2} from 'lucide-react';
import TranslationService from '@/services/TranslationService';
import BootstrapService from '@/services/BootstrapService';
import {
    deleteDictionaryEntity,
    getAdminDictionaries,
    saveDictionaryEntity,
    type AdminDictionaries,
    type AdminDictionaryEntity,
    type DictionaryEntityPayload,
    type DictionaryType,
} from '../../api/adminDictionaries';

import './DictionaryAdminPage.scss';

const dictionaryTypes: DictionaryType[] = ['symptoms', 'triggers', 'meds'];
const supportedLocales = ['en', 'ru', 'de'];

function t(key: string, fallback: string): string {
    const value = TranslationService.t(`migrainediary.${key}`);
    return value === `migrainediary.${key}` ? fallback : value;
}

function localized(entity: AdminDictionaryEntity, locale: string) {
    return entity.translations.find(item => item.locale === locale)
        ?? entity.translations.find(item => item.locale === 'en')
        ?? entity.translations[0];
}

export default function DictionaryAdminPage() {
    const [activeType, setActiveType] = useState<DictionaryType>('symptoms');
    const [dictionaries, setDictionaries] = useState<AdminDictionaries | null>(null);
    const [loading, setLoading] = useState(true);
    const [saving, setSaving] = useState(false);
    const [error, setError] = useState('');
    const [editing, setEditing] = useState<AdminDictionaryEntity | null>(null);
    const [formOpen, setFormOpen] = useState(false);
    const [form, setForm] = useState<DictionaryEntityPayload>({code: '', translations: {}});
    const locale = BootstrapService.getLocale();

    const load = useCallback(async () => {
        setLoading(true);
        setError('');
        try {
            setDictionaries(await getAdminDictionaries());
        } catch {
            setError(t('admin_dictionaries_load_error', 'Could not load dictionaries.'));
        } finally {
            setLoading(false);
        }
    }, []);

    useEffect(() => { void load(); }, [load]);

    const entries = dictionaries?.[activeType] ?? [];
    const orderedLocales = useMemo(() => [...new Set([...supportedLocales, locale])], [locale]);

    const startCreate = () => {
        setEditing(null);
        setFormOpen(true);
        setForm({code: '', translations: Object.fromEntries(orderedLocales.map(item => [item, {name: '', description: ''}]))});
        setError('');
    };

    const startEdit = (entity: AdminDictionaryEntity) => {
        setEditing(entity);
        setFormOpen(true);
        setForm({
            code: entity.code,
            translations: Object.fromEntries(orderedLocales.map(item => {
                const translation = entity.translations.find(row => row.locale === item);
                return [item, {name: translation?.name ?? '', description: translation?.description ?? ''}];
            })),
        });
        setError('');
    };

    const updateTranslation = (targetLocale: string, field: 'name' | 'description', value: string) => {
        setForm(current => ({
            ...current,
            translations: {
                ...current.translations,
                [targetLocale]: {
                    name: current.translations[targetLocale]?.name ?? '',
                    description: current.translations[targetLocale]?.description ?? '',
                    [field]: value,
                },
            },
        }));
    };

    const submit = async (event: FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        setSaving(true);
        setError('');
        const translations = Object.fromEntries(Object.entries(form.translations)
            .filter(([key, value]) => value.name.trim() || (!editing && key === 'en'))
            .map(([key, value]) => [key, {
                name: value.name.trim(),
                description: value.description?.trim() || null,
            }]));
        try {
            await saveDictionaryEntity(activeType, {...form, code: form.code.trim(), translations}, editing?.id);
            setEditing(null);
            setFormOpen(false);
            await load();
        } catch {
            setError(t('admin_dictionary_save_error', 'Could not save this entry. Check the code and required translations.'));
        } finally {
            setSaving(false);
        }
    };

    const remove = async (entity: AdminDictionaryEntity) => {
        const label = localized(entity, locale)?.name ?? entity.code;
        if (!window.confirm(t('admin_dictionary_delete_confirm', 'Delete this dictionary entry?') + ` (${label})`)) return;
        setError('');
        try {
            await deleteDictionaryEntity(activeType, entity.id);
            setDictionaries(current => current ? {...current, [activeType]: current[activeType].filter(item => item.id !== entity.id)} : current);
        } catch {
            setError(t('admin_dictionary_delete_error', 'Could not delete this entry.'));
        }
    };

    return <main className="migraine-dictionary-admin">
        <header className="migraine-dictionary-admin__header">
            <div>
                <h1>{t('admin_dictionaries', 'Migraine dictionaries')}</h1>
                <p>{t('admin_dictionaries_description', 'Manage the shared symptoms, triggers and medications available in the diary.')}</p>
            </div>
            <button type="button" className="migraine-dictionary-admin__primary" onClick={startCreate}><Plus size={17}/>{t('admin_dictionary_add', 'Add entry')}</button>
        </header>

        <nav className="migraine-dictionary-admin__tabs" aria-label={t('admin_dictionaries', 'Migraine dictionaries')}>
            {dictionaryTypes.map(type => <button key={type} type="button" className={activeType === type ? 'is-active' : ''} onClick={() => {setActiveType(type); setEditing(null); setFormOpen(false);}}>
                {t(type, type === 'meds' ? 'Medications' : type[0].toUpperCase() + type.slice(1))}
            </button>)}
        </nav>

        {error && <p className="migraine-dictionary-admin__error" role="alert">{error}</p>}

        {formOpen && <form className="migraine-dictionary-admin__form" onSubmit={event => void submit(event)}>
            <h2>{editing ? t('admin_dictionary_edit', 'Edit entry') : t('admin_dictionary_add', 'Add entry')}</h2>
            <label>{t('admin_dictionary_code', 'Code')}<input required maxLength={255} value={form.code} onChange={event => setForm(current => ({...current, code: event.target.value}))}/></label>
            <div className="migraine-dictionary-admin__translations">
                {orderedLocales.map(item => <fieldset key={item}>
                    <legend>{item.toUpperCase()}</legend>
                    <label>{t('admin_dictionary_name', 'Name')}<input required={!editing && item === 'en'} maxLength={255} value={form.translations[item]?.name ?? ''} onChange={event => updateTranslation(item, 'name', event.target.value)}/></label>
                    <label>{t('admin_dictionary_description', 'Description')}<textarea maxLength={1000} value={form.translations[item]?.description ?? ''} onChange={event => updateTranslation(item, 'description', event.target.value)}/></label>
                </fieldset>)}
            </div>
            <div className="migraine-dictionary-admin__form-actions">
                <button type="button" onClick={() => {setFormOpen(false); setEditing(null);}}>{t('cancel', 'Cancel')}</button>
                <button type="submit" className="migraine-dictionary-admin__primary" disabled={saving}>{saving ? t('saving', 'Saving…') : t('save', 'Save')}</button>
            </div>
        </form>}

        {loading ? <p>{t('loading', 'Loading')}…</p> : <div className="migraine-dictionary-admin__list">
            {entries.length === 0 ? <p>{t('admin_dictionaries_empty', 'No entries yet.')}</p> : entries.map(entity => <article className="migraine-dictionary-admin__item" key={entity.id}>
                <div><strong>{localized(entity, locale)?.name ?? entity.code}</strong><code>{entity.code}</code><span>{entity.translations.length} {t('admin_dictionary_translations', 'translations')}</span></div>
                <div className="migraine-dictionary-admin__item-actions">
                    <button type="button" onClick={() => startEdit(entity)} aria-label={t('edit', 'Edit')}><Pencil size={16}/></button>
                    <button type="button" onClick={() => void remove(entity)} aria-label={t('delete', 'Delete')}><Trash2 size={16}/></button>
                </div>
            </article>)}
        </div>}
    </main>;
}
