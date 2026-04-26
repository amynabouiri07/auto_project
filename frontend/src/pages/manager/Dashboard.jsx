// src/pages/manager/Dashboard.jsx
import { useAuth } from '../../contexts/AuthContext';

const ManagerDashboard = () => {
    const { user } = useAuth();

    return (
        <div>
            <h1 className="text-2xl font-bold text-gray-800 mb-6">Dashboard Manager</h1>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">⏳</div>
                    <h3 className="text-gray-500 text-sm">Quizzes en attente</h3>
                    <p className="text-2xl font-bold text-orange-600">--</p>
                </div>
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">✅</div>
                    <h3 className="text-gray-500 text-sm">Quizzes validés</h3>
                    <p className="text-2xl font-bold text-green-600">--</p>
                </div>
                <div className="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div className="text-3xl mb-2">📚</div>
                    <h3 className="text-gray-500 text-sm">Formations</h3>
                    <p className="text-2xl font-bold text-gray-800">--</p>
                </div>
            </div>

            <div className="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h2 className="text-lg font-semibold text-gray-800 mb-4">Bienvenue, {user?.prenom} !</h2>
                <p className="text-gray-600">En tant que Manager, vous pouvez valider les quizzes, gérer les spécialités, compétences et formations.</p>
            </div>
        </div>
    );
};

export default ManagerDashboard;