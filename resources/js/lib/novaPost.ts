import { route } from "@/lib/route";
import axios from "axios";
import type { ComboboxItem } from "@/UI/Combobox";

type NpItem = { ref: string; name: string };

const toItems = (items: NpItem[]): ComboboxItem[] =>
    items.map((item) => ({ value: item.ref, label: item.name }));

export async function fetchCities(query: string): Promise<ComboboxItem[]> {
    const { data } = await axios.get<{ ref: string; name: string }[]>(
        route("np.cities"),
        { params: { query } },
    );

    return toItems(data);
}

export async function fetchWarehouses(
    cityRef: string,
    query: string,
): Promise<ComboboxItem[]> {
    const { data } = await axios.get<{ ref: string; name: string }[]>(
        route("np.warehouses"),
        { params: { city_ref: cityRef, query } },
    );

    return toItems(data);
}
