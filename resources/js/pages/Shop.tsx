import { Head } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';
import ProductCard from '@/Components/ProductCard';
import CartSidebar from '@/Components/CartSidebar';

interface Product {
    id: number;
    code: string;
    name: string;
    price_cents: number;
    formatted_price: string;
}

interface CartItem {
    code: string;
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

export default function Shop() {
    const [products, setProducts] = useState<Product[]>([]);
    const [cart, setCart] = useState<Record<string, number>>({});
    const [cartTotal, setCartTotal] = useState<CartTotal | null>(null);
    const [loading, setLoading] = useState(false);

    // Fetch products on mount
    useEffect(() => {
        axios.get('/api/products')
            .then((response) => {
                setProducts(response.data);
            })
            .catch((error) => {
                console.error('Error fetching products:', error);
            });
    }, []);

    // Recalculate totals when cart changes
    useEffect(() => {
        const calculateTotal = async () => {
            const items = Object.entries(cart)
                .filter(([_, quantity]) => quantity > 0)
                .map(([code, quantity]) => ({ code, quantity }));

            if (items.length === 0) {
                setCartTotal(null);
                return;
            }

            setLoading(true);
            try {
                const response = await axios.post('/api/checkout/total', { items });
                setCartTotal(response.data);
            } catch (error) {
                console.error('Error calculating total:', error);
            } finally {
                setLoading(false);
            }
        };

        // Debounce the calculation
        const timer = setTimeout(calculateTotal, 300);
        return () => clearTimeout(timer);
    }, [cart]);

    const updateQuantity = (code: string, quantity: number) => {
        setCart((prev) => {
            if (quantity <= 0) {
                const { [code]: _, ...rest } = prev;
                return rest;
            }
            return { ...prev, [code]: quantity };
        });
    };

    const incrementQuantity = (code: string) => {
        updateQuantity(code, (cart[code] || 0) + 1);
    };

    const decrementQuantity = (code: string) => {
        updateQuantity(code, (cart[code] || 0) - 1);
    };

    const getCartItems = (): Array<{ product: Product; quantity: number }> => {
        return Object.entries(cart)
            .filter(([_, quantity]) => quantity > 0)
            .map(([code, quantity]) => {
                const product = products.find((p) => p.code === code);
                return product ? { product, quantity } : null;
            })
            .filter((item) => item !== null) as Array<{ product: Product; quantity: number }>;
    };

    return (
        <>
            <Head title="Acme Widget Co. - Shop" />

            <div className="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100">
                {/* Header */}
                <header className="bg-white shadow-sm border-b">
                    <div className="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        <h1 className="text-3xl font-bold text-slate-900">
                            🛒 Acme Widget Co.
                        </h1>
                        <p className="mt-1 text-sm text-slate-600">
                            Premium widgets for all your needs
                        </p>
                    </div>
                </header>

                {/* Main Content */}
                <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
                        {/* Products Grid */}
                        <div className="lg:col-span-2">
                            <h2 className="mb-6 text-2xl font-semibold text-slate-800">
                                Our Products
                            </h2>
                            <div className="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                {products.map((product) => (
                                    <ProductCard
                                        key={product.code}
                                        product={product}
                                        quantity={cart[product.code] || 0}
                                        onIncrement={() => incrementQuantity(product.code)}
                                        onDecrement={() => decrementQuantity(product.code)}
                                    />
                                ))}
                            </div>
                        </div>

                        {/* Cart Sidebar */}
                        <div className="lg:col-span-1">
                            <CartSidebar
                                items={getCartItems()}
                                total={cartTotal}
                                loading={loading}
                                onIncrement={incrementQuantity}
                                onDecrement={decrementQuantity}
                            />
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
