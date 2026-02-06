import { Plus, Minus } from 'lucide-react';

interface Product {
    id: number;
    code: string;
    name: string;
    price_cents: number;
    formatted_price: string;
}

interface ProductCardProps {
    product: Product;
    quantity: number;
    onIncrement: () => void;
    onDecrement: () => void;
}

export default function ProductCard({
    product,
    quantity,
    onIncrement,
    onDecrement,
}: ProductCardProps) {
    const getBadgeColor = (code: string) => {
        switch (code) {
            case 'R01':
                return 'bg-red-100 text-red-800 border-red-200';
            case 'G01':
                return 'bg-green-100 text-green-800 border-green-200';
            case 'B01':
                return 'bg-blue-100 text-blue-800 border-blue-200';
            default:
                return 'bg-gray-100 text-gray-800 border-gray-200';
        }
    };

    const getGradient = (code: string) => {
        switch (code) {
            case 'R01':
                return 'from-red-500 to-red-600';
            case 'G01':
                return 'from-green-500 to-green-600';
            case 'B01':
                return 'from-blue-500 to-blue-600';
            default:
                return 'from-gray-500 to-gray-600';
        }
    };

    return (
        <div className="group relative overflow-hidden rounded-xl bg-white p-6 shadow-md transition-all duration-300 hover:shadow-xl border border-slate-200">
            {/* Product Icon/Badge */}
            <div className="mb-4 flex items-center justify-between">
                <div
                    className={`flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br ${getGradient(product.code)} shadow-lg`}
                >
                    <span className="text-2xl font-bold text-white">
                        {product.code[0]}
                    </span>
                </div>
                <span
                    className={`rounded-full border px-3 py-1 text-xs font-semibold ${getBadgeColor(product.code)}`}
                >
                    {product.code}
                </span>
            </div>

            {/* Product Info */}
            <h3 className="mb-2 text-xl font-semibold text-slate-900">
                {product.name}
            </h3>
            <p className="mb-4 text-2xl font-bold text-slate-900">
                {product.formatted_price}
            </p>

            {/* Special Offer Badge for R01 */}
            {product.code === 'R01' && (
                <div className="mb-4">
                    <span className="inline-block rounded-md bg-gradient-to-r from-amber-400 to-orange-500 px-3 py-1 text-xs font-semibold text-white shadow-sm">
                        🎁 Buy 1, Get 2nd Half Off!
                    </span>
                </div>
            )}

            {/* Quantity Controls */}
            <div className="flex items-center justify-between rounded-lg bg-slate-50 p-3">
                <button
                    onClick={onDecrement}
                    disabled={quantity === 0}
                    className="flex h-8 w-8 items-center justify-center rounded-full bg-white text-slate-700 shadow-sm transition-all hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40"
                >
                    <Minus className="h-4 w-4" />
                </button>

                <span className="min-w-[3rem] text-center text-lg font-semibold text-slate-900">
                    {quantity}
                </span>

                <button
                    onClick={onIncrement}
                    className="flex h-8 w-8 items-center justify-center rounded-full bg-slate-900 text-white shadow-sm transition-all hover:bg-slate-800"
                >
                    <Plus className="h-4 w-4" />
                </button>
            </div>

            {/* Added to Cart Indicator */}
            {quantity > 0 && (
                <div className="absolute right-0 top-0 -mr-2 -mt-2 flex h-8 w-8 items-center justify-center rounded-full bg-green-500 text-xs font-bold text-white shadow-lg">
                    ✓
                </div>
            )}
        </div>
    );
}
