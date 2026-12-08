export type SuccessOrderProps = {
    number: number;
    delivery_method: "nova_post" | "pickup";
    city: string | null;
    warehouse: string | null;
};
