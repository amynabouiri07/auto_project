// src/components/layout/Sidebar.jsx
import { NavLink } from 'react-router-dom';
import { useAuth } from '../../contexts/AuthContext';

const Sidebar = () => {
    const { user } = useAuth();

    // Menu selon le rôle
    const getMenuItems = () => {
        const common = [
            { path: '/specialites', label: '📚 Spécialités', roles: ['ADMIN', 'MANAGER', 'FORMATEUR', 'USER'] },
            { path: '/formations', label: '📖 Formations', roles: ['ADMIN', 'MANAGER', 'FORMATEUR', 'USER'] },
            { path: '/quizzes', label: '📝 Quizzes', roles: ['ADMIN', 'MANAGER', 'FORMATEUR', 'USER'] },
        ];

        const admin = [
            { path: '/admin', label: '📊 Dashboard', roles: ['ADMIN'] },
            { path: '/admin/users', label: '👥 Utilisateurs', roles: ['ADMIN'] },
            { path: '/admin/parametres', label: '⚙️ Paramètres IA', roles: ['ADMIN'] },
        ];

        const manager = [
            { path: '/manager', label: '📊 Dashboard', roles: ['MANAGER'] },
            { path: '/manager/validations', label: '✅ Validations', roles: ['MANAGER'] },
            { path: '/manager/specialites', label: '📚 Gérer Spécialités', roles: ['MANAGER'] },
            { path: '/manager/competences', label: '🎯 Gérer Compétences', roles: ['MANAGER'] },
            { path: '/manager/formations', label: '📖 Gérer Formations', roles: ['MANAGER'] },
            { path: '/manager/certificats', label: '🏅 Certificats', roles: ['MANAGER'] },
        ];

        const formateur = [
            { path: '/formateur', label: '📊 Dashboard', roles: ['FORMATEUR'] },
            { path: '/formateur/quizzes', label: '📝 Mes Quizzes', roles: ['FORMATEUR'] },
            { path: '/formateur/questions', label: '❓ Questions', roles: ['FORMATEUR'] },
        ];

        const userMenu = [
            { path: '/dashboard', label: '📊 Dashboard', roles: ['USER'] },
            { path: '/dashboard/tentatives', label: '🎯 Mes Tentatives', roles: ['USER'] },
            { path: '/dashboard/certificats', label: '🏅 Mes Certificats', roles: ['USER'] },
            { path: '/dashboard/recommandations', label: '💡 Recommandations', roles: ['USER'] },
        ];

        let items = [];
        switch (user?.role) {
            case 'ADMIN': items = [...admin, ...common]; break;
            case 'MANAGER': items = [...manager, ...common]; break;
            case 'FORMATEUR': items = [...formateur, ...common]; break;
            default: items = [...userMenu, ...common];
        }
        return items;
    };

    const getRoleBadge = () => {
        const badges = {
            ADMIN: { label: 'Admin', color: 'bg-purple-100 text-purple-700' },
            MANAGER: { label: 'Manager', color: 'bg-green-100 text-green-700' },
            FORMATEUR: { label: 'Formateur', color: 'bg-orange-100 text-orange-700' },
            USER: { label: 'Utilisateur', color: 'bg-blue-100 text-blue-700' },
        };
        return badges[user?.role] || badges.USER;
    };

    const badge = getRoleBadge();

    return (
        <aside className="w-64 bg-white border-r border-gray-200 min-h-screen flex flex-col">
            {/* Logo */}
            <div className="p-6 border-b border-gray-100">
                <h1 className="text-xl font-bold text-gray-800">🎓 Quiz Platform</h1>
            </div>

            {/* User info */}
            <div className="p-4 border-b border-gray-100">
                <p className="font-medium text-gray-800 text-sm">
                    {user?.prenom} {user?.nom}
                </p>
                <span className={`inline-block text-xs px-2 py-1 rounded-full mt-1 ${badge.color}`}>
                    {badge.label}
                </span>
            </div>

            {/* Navigation */}
            <nav className="flex-1 p-4 space-y-1 overflow-y-auto">
                {getMenuItems().map((item) => (
                    <NavLink
                        key={item.path}
                        to={item.path}
                        end={item.path.split('/').length <= 2}
                        className={({ isActive }) =>
                            `block px-4 py-2.5 rounded-lg text-sm transition ${
                                isActive
                                    ? 'bg-blue-50 text-blue-700 font-medium'
                                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-800'
                            }`
                        }
                    >
                        {item.label}
                    </NavLink>
                ))}
            </nav>
        </aside>
    );
};

export default Sidebar;