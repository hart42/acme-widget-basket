import { ShoppingCart, Loader2, Plus, Minus, Tag, Truck, DollarSign } from 'lucide-react';

interface Product {
    id: number;
    code: string;
    name: string;
    price_cents: number;
    formatted_price: string;
}

interface CartItem {
    product: Product;
    quantity: number;
}

interface CartTotal {
    subtotal_cents: number;
    discounts: Array<{
        code: string;
        description: string;
        amount_cents: number;
        amount: string;
    }>;
    total_discount_cents: number;
    shipping_cents: number;
    total_cents: number;
    formatted: {
        subtotal: string;
        discounts: Array<{
            code: string;
            description: string;
            amount_cents: number;
            amount: string;
        }>;
        total_discount: string;
        shipping: string;
        total: string;
    };
}

interface CartSidebarProps {
    items: CartItem[];
    total: CartTotal | null;
    loading: boolean;
    onIncrement: (code: string) => void;
    onDecrement: (code: string) => void;
}

export default function CartSidebar({
    items,
    total,
    loading,
    onIncrement,
    onDecrement,
}: CartSidebarProps) {
    const isEmpty = items.length === 0;

    return (
        <div className="sticky top-8">
            <div className="overflow-hidden rounded-xl bg-white shadow-lg border border-slate-200">
                {/* Header */}
                <div className="bg-gradient-to-r from-slate-800 to-slate-900 p-6">
                    <div className="flex items-center gap-3">
                        <ShoppingCart className="h-6 w-6 text-white" />
                        <h2 className="text-xl font-bold text-white">Shopping Cart</h2>
                    </div>
                </div>

                {/* Cart Items */}
                <div className="max-h-[400px] overflow-y-auto p-6">
                    {isEmpty ? (
                        <div className="flex flex-col items-center justify-center py-12 text-slate-500">
                            <ShoppingCart className="mb-3 h-12 w-12 text-slate-300" />
                            <p className="text-sm">Your cart is empty</p>
                            <p className="mt-1 text-xs text-slate-400">
                                Add products to get started
                            </p>
                        </div>
                    ) : (
                        <div className="space-y-4">
                            {items.map((item) => (
                                <div
                                    key={item.product.code}
                                    className="flex items-center justify-between rounded-lg bg-slate-50 p-3"
                                >
                                    <div className="flex-1">
                                        <p className="font-semibold text-slate-900">
                                            {item.product.name}
                                        </p>
                                        <p className="text-sm text-slate-600">
                                            {item.product.formatted_price} each
                                        </p>
                                    </div>

                                    <div className="flex items-center gap-2">
                                        <button
                                            onClick={() => onDecrement(item.product.code)}
                                            className="flex h-7 w-7 items-center justify-center rounded-full bg-white text-slate-700 shadow-sm transition-all hover:bg-slate-100"
                                        >
                                            <Minus className="h-3 w-3" />
                                        </button>

                                        <span className="min-w-[2rem] text-center font-semibold text-slate-900">
                                            {item.quantity}
                                        </span>

                                        <button
                                            onClick={() => onIncrement(item.product.code)}
                                            className="flex h-7 w-7 items-center justify-center rounded-full bg-slate-900 text-white shadow-sm transition-all hover:bg-slate-800"
                                        >
                                            <Plus className="h-3 w-3" />
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Totals Section */}
                {!isEmpty && (
                    <div className="border-t border-slate-200 bg-slate-50 p-6">
                        {loading ? (
                            <div className="flex items-center justify-center py-8">
                                <Loader2 className="h-8 w-8 animate-spin text-slate-400" />
                            </div>
                        ) : total ? (
                            <div className="space-y-3">
                                {/* Subtotal */}
                                <div className="flex items-center justify-between text-sm">
                                    <span className="flex items-center gap-2 text-slate-600">
                                        <DollarSign className="h-4 w-4" />
                                        Subtotal
                                    </span>
                                    <span className="font-semibold text-slate-900">
                                        {total.formatted.subtotal}
                                    </span>
                                </div>

                                {/* Discounts */}
                                {total.discounts.length > 0 && (
                                    <div className="space-y-2">
                                        {total.discounts.map((discount) => (
                                            <div
                                                key={discount.code}
                                                className="flex items-start justify-between rounded-lg bg-green-50 p-3 text-sm border border-green-200"
                                            >
                                                <div className="flex items-start gap-2">
                                                    <Tag className="mt-0.5 h-4 w-4 text-green-600" />
                                                    <div>
                                                        <p className="font-medium text-green-800">
                                                            Discount Applied
                                                        </p>
                                                        <p className="text-xs text-green-600">
                                                            {discount.description}
                                                        </p>
                                                    </div>
                                                </div>
                                                <span className="font-semibold text-green-700">
                                                    -{discount.amount}
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                )}

                                {/* Shipping */}
                                <div className="flex items-center justify-between text-sm">
                                    <span className="flex items-center gap-2 text-slate-600">
                                        <Truck className="h-4 w-4" />
                                        Shipping
                                    </span>
                                    <span className="font-semibold text-slate-900">
                                        {total.shipping_cents === 0 ? (
                                            <span className="text-green-600">FREE</span>
                                        ) : (
                                            total.formatted.shipping
                                        )}
                                    </span>
                                </div>

                                {/* Total */}
                                <div className="mt-4 flex items-center justify-between border-t border-slate-300 pt-4">
                                    <span className="text-lg font-bold text-slate-900">
                                        Total
                                    </span>
                                    <span className="text-2xl font-bold text-slate-900">
                                        {total.formatted.total}
                                    </span>
                                </div>

                                {/* Checkout Button */}
                                <button className="mt-4 w-full rounded-lg bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-3 font-semibold text-white shadow-lg transition-all hover:from-slate-700 hover:to-slate-800 hover:shadow-xl">
                                    Proceed to Checkout
                                </button>
                            </div>
                        ) : null}
                    </div>
                )}
            </div>
        </div>
    );
}
