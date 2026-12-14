import type {RouteObject} from 'react-router-dom';
import type {MenuItem} from '@/types/Menu';
import type {ReactModule} from '@/types/Module';

import {BookOpen, ListTree} from 'lucide-react';

import DashboardPage from './pages/Dashboard/DashboardPage';
import DictionaryAdminPage from './pages/Admin/DictionaryAdminPage';

const routes: RouteObject[] = [
    {
        path: 'migraine-diary',
        element: <DashboardPage/>,
        handle: {
            title: 'migrainediary.widget_title',
        },
    },
    {
        path: 'migraine-diary/admin/dictionaries',
        element: <DictionaryAdminPage/>,
        handle: {
            title: 'migrainediary.admin_dictionaries',
        },
    },
];

const navigation: MenuItem[] = [
    {
        id: 'migraine-diary',
        title: 'migrainediary.widget_title',
        section: 'modules',
        order: 100,
        icon: 'migrainediary:book',
        children: [
            {
                id: 'migraine-diary-home',
                title: 'migrainediary.widget_title',
                route: '/migraine-diary',
                section: 'modules',
                order: 10,
                icon: 'migrainediary:book',
                roles: ['admin', 'user'],
            },
            {
                id: 'migraine-diary-dictionaries',
                title: 'migrainediary.admin_dictionaries',
                route: '/migraine-diary/admin/dictionaries',
                section: 'modules',
                order: 20,
                icon: 'migrainediary:list-tree',
                roles: ['admin'],
            },
        ],
    },
];

const icons = {
    book: BookOpen,
    'list-tree': ListTree,
};

const moduleDefinition: ReactModule = {
    id: 'migrainediary',
    name: 'MigraineDiary',
    routes,
    navigation,
    icons,
};

export default moduleDefinition;
