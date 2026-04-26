// src/pages/admin/Dashboard.jsx
import { useAuth } from '../../contexts/AuthContext';

const AdminDashboard = () => {
    const { user } = useAuth();

    return (
        <div>
            <h1 className="text-2xl font-bold text-gray-800 mb-6">Dashboard Admin</h1>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">👥</div>
                    <h3 className="text-gray-500 text-sm">Utilisateurs</h3>
                    <p className="text-2xl font-bold text-gray-800">--</p>
                </div>
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">📚</div>
                    <h3 className="text-gray-500 text-sm">Spécialités</h3>
                    <p className="text-2xl font-bold text-gray-800">--</p>
                </div>
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">📝</div>
                    <h3 className="text-gray-500 text-sm">Quizzes</h3>
                    <p className="text-2xl font-bold text-gray-800">--</p>
                </div>
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">🏅</div>
                    <h3 className="text-gray-500 text-sm">Certificats</h3>
                    <p className="text-2xl font-bold text-gray-800">--</p>
                </div>
            </div>

            <div className="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 className="text-lg font-semibold text-gray-800 mb-4">Informations</h2>
                <p className="text-gray-600">Connecté en tant que : <strong>{user?.prenom} {user?.nom}</strong></p>
                <p className="text-gray-600">Rôle : <strong>{user?.role}</strong></p>
                <p className="text-gray-600">Email : <strong>{user?.email}</strong></p>
            </div>
        </div>
    );
};

export default AdminDashboard;