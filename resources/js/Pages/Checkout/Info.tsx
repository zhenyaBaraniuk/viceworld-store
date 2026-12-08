import "../../../css/front/pages/checkout/info.css";
import Combobox, { type ComboboxItem } from "@/UI/Combobox";
import FormField from "@/UI/FormField";
import { useForm } from "@inertiajs/react";
import { useRoute } from "@/lib/route";
import clsx from "clsx";
import type { CheckoutProps } from "@/types";
import { useTranslation } from "@/hooks/useTranslation";
import { useState } from "react";
import { fetchCities, fetchWarehouses } from "@/lib/novaPost";

const PAYMENT_ICONS: Record<string, string> = {
    liqpay: "/images/payment/liqpay.png",
    monobank: "/images/payment/mono.png",
};

export default function Info({ payment_methods, customer }: CheckoutProps) {
    const route = useRoute();
    const { t } = useTranslation();
    const { data, post, setData, errors, processing } = useForm({
        email: customer?.email ?? "",
        phone: customer?.phone ?? "",
        delivery_method: "nova_post",
        city_ref: "",
        warehouse_ref: "",
        payment_method: "monobank",
    });

    const [city, setCity] = useState<ComboboxItem | null>(null);
    const [cities, setCities] = useState<ComboboxItem[]>([]);

    const [warehouse, setWarehouse] = useState<ComboboxItem | null>(null);
    const [warehouses, setWarehouses] = useState<ComboboxItem[]>([]);

    const searchCities = async (query: string) => {
        setCities(await fetchCities(query));
    };

    const searchWarehouses = async (query: string) => {
        setWarehouses(await fetchWarehouses(data.city_ref, query));
    };

    const selectCity = (item: ComboboxItem) => {
        setCity(item);
        setData("city_ref", item.value);

        setWarehouse(null);
        setWarehouses([]);
        setData("warehouse_ref", "");
    };

    const selectWarehouse = (item: ComboboxItem) => {
        setWarehouse(item);
        setData("warehouse_ref", item.value);
    };

    const handleSubmit = () => {
        post(route("checkout.store"));
    };

    return (
        <div className="info space-y-24">
            <section>
                <h2 className="info__title font-headline">
                    {t("checkout.contact_info_title")}
                </h2>

                <div className="info__contacts">
                    <FormField
                        label={t("checkout.email_label")}
                        type="email"
                        placeholder={t("checkout.email_placeholder")}
                        value={data.email}
                        onChange={(value) => setData("email", value)}
                        error={errors.email}
                    />

                    <FormField
                        label={t("checkout.phone_label")}
                        type="tel"
                        placeholder={t("checkout.phone_placeholder")}
                        value={data.phone}
                        onChange={(value) => setData("phone", value)}
                        error={errors.phone}
                    />
                </div>
            </section>

            <section>
                <h2 className="info__title font-headline">
                    {t("checkout.delivery_title")}
                </h2>

                <div className="info__delivery">
                    <div
                        onClick={() => setData("delivery_method", "nova_post")}
                        className={clsx(
                            "info__delivery-form bg-white cursor-pointer transition-colors",
                            data.delivery_method === "nova_post"
                                ? "border-2 border-primary-container"
                                : "border-2 border-transparent hover:border-surface-container-highest",
                        )}
                    >
                        <div>
                            <div className="flex justify-between items-start mb-2">
                                <span className="font-headline font-bold uppercase tracking-tight text-lg">
                                    {t("checkout.delivery_nova_post")}
                                </span>

                                <span
                                    className={clsx(
                                        "material-symbols-outlined",
                                        data.delivery_method === "nova_post"
                                            ? "text-primary-container"
                                            : "text-outline",
                                    )}
                                    style={
                                        data.delivery_method === "nova_post"
                                            ? {
                                                  fontVariationSettings:
                                                      "'FILL' 1",
                                              }
                                            : undefined
                                    }
                                >
                                    {data.delivery_method === "nova_post"
                                        ? "check_circle"
                                        : "radio_button_unchecked"}
                                </span>
                            </div>

                            <div className="text-right">
                                <p className="info__delivery-price font-headline">
                                    ₴85.00
                                </p>
                            </div>
                        </div>
                    </div>

                    <div
                        onClick={() => setData("delivery_method", "pickup")}
                        className={clsx(
                            "info__delivery-form bg-white cursor-pointer transition-colors",
                            data.delivery_method === "pickup"
                                ? "border-2 border-primary-container"
                                : "border-2 border-transparent hover:border-surface-container-highest",
                        )}
                    >
                        <div>
                            <div className="flex justify-between items-start mb-2">
                                <span className="font-headline font-bold uppercase tracking-tight text-lg">
                                    {t("checkout.delivery_pickup")}
                                </span>

                                <span
                                    className={clsx(
                                        "material-symbols-outlined",
                                        data.delivery_method === "pickup"
                                            ? "text-primary-container"
                                            : "text-outline",
                                    )}
                                    style={
                                        data.delivery_method === "pickup"
                                            ? {
                                                  fontVariationSettings:
                                                      "'FILL' 1",
                                              }
                                            : undefined
                                    }
                                >
                                    {data.delivery_method === "pickup"
                                        ? "check_circle"
                                        : "radio_button_unchecked"}
                                </span>
                            </div>

                            <p className="text-xs uppercase text-outline font-bold tracking-wider">
                                {t("checkout.pickup_address")}
                            </p>
                        </div>
                    </div>
                </div>

                {data.delivery_method === "nova_post" && (
                    <div className="info__shipping mt-6">
                        <Combobox
                            label={t("checkout.city_label")}
                            placeholder="Оберіть місто"
                            items={cities}
                            value={city}
                            onChange={selectCity}
                            onSearch={searchCities}
                            error={errors.city_ref}
                        />

                        <Combobox
                            label="Відділення"
                            key={city?.value}
                            placeholder="Оберіть відділення"
                            items={warehouses}
                            value={warehouse}
                            onChange={selectWarehouse}
                            onSearch={searchWarehouses}
                            disabled={!city}
                            error={errors.warehouse_ref}
                        />
                    </div>
                )}
            </section>

            <section>
                <h2 className="info__title font-headline">
                    {t("checkout.payment_title")}
                </h2>

                <div className="info__payment">
                    {payment_methods.map((method) => (
                        <div
                            key={method.value}
                            onClick={() =>
                                setData("payment_method", method.value)
                            }
                            className={clsx(
                                "info__payment-form bg-white group cursor-pointer transition-colors",
                                data.payment_method === method.value
                                    ? "border-2 border-primary-container"
                                    : "border-2 border-transparent hover:border-surface-container-highest",
                            )}
                        >
                            <div className="flex items-center gap-6">
                                <img
                                    src={PAYMENT_ICONS[method.value]}
                                    alt={method.name}
                                    className="info__payment-title"
                                />
                            </div>

                            <span
                                className={clsx(
                                    "material-symbols-outlined transition-colors",
                                    data.payment_method === method.value
                                        ? "text-primary-container"
                                        : "text-outline group-hover:text-primary-container",
                                )}
                                style={
                                    data.payment_method === method.value
                                        ? { fontVariationSettings: "'FILL' 1" }
                                        : undefined
                                }
                            >
                                {data.payment_method === method.value
                                    ? "check_circle"
                                    : "radio_button_unchecked"}
                            </span>
                        </div>
                    ))}
                </div>
            </section>

            <div className="info__btn">
                <button
                    onClick={handleSubmit}
                    disabled={processing}
                    className="info__btn-title bg-on-surface text-white font-headline hover:bg-primary-container transition-colors duration-300"
                >
                    {t("checkout.place_order")}
                </button>
            </div>
        </div>
    );
}
