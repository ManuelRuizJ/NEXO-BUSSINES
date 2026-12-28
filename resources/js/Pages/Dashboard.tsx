import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, usePage } from '@inertiajs/react';
import { PageProps } from '@/types';

export default function Dashboard() {
    const { currentBusiness, businesses } = usePage<PageProps>().props;

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                            <h3 className="text-lg font-semibold">
                                Dashboard de: {currentBusiness?.name}
                            </h3>
                        </div>
                    </div>

                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <h4 className="mb-3 font-semibold">Cambiar de negocio</h4>
                            <ul className="space-y-2">
                                {businesses.map((business) => (
                                    <li key={business.id}>
                                        {business.id === currentBusiness?.id ? (
                                            <span className="text-sm font-medium text-gray-900">
                                                {business.name} (activo)
                                            </span>
                                        ) : (
                                            <Link
                                                href={`/businesses/${business.id}/switch`}
                                                method="post"
                                                as="button"
                                                className="text-sm text-indigo-600 underline hover:text-indigo-800"
                                            >
                                                {business.name}
                                            </Link>
                                        )}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}