import "@css/front/components/combobox.css";
import * as Popover from "@radix-ui/react-popover";
import { Command } from "cmdk";
import { useState } from "react";

export type ComboboxItem = {
    value: string;
    label: string;
};

type ComboboxProps = {
    label: string;
    placeholder?: string;
    value: ComboboxItem | null;
    onChange: (value: ComboboxItem) => void;
    onSearch: (query: string) => void;
    items: ComboboxItem[];
};

export default function Combobox({
    label,
    placeholder,
    value,
    onChange,
    onSearch,
    items,
}: ComboboxProps) {
    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState("");

    return (
        <div>
            <label className="combobox__label text-neutral-400">{label}</label>

            <Popover.Root open={open} onOpenChange={setOpen}>
                <Popover.Trigger
                    type="button"
                    className="combobox__trigger border-neutral-200"
                >
                    {value?.label ?? placeholder}
                </Popover.Trigger>
                <Popover.Portal>
                    <Popover.Content>
                        <Command shouldFilter={false}>
                            <Command.Input
                                placeholder={placeholder}
                                value={query}
                                onValueChange={(text) => {
                                    setQuery(text);
                                    onSearch(text);
                                }}
                            />
                            <Command.List>
                                <Command.Empty>
                                    Нічого не знайдено
                                </Command.Empty>
                                {items.map((item) => (
                                    <Command.Item
                                        key={item.value}
                                        value={item.value}
                                        onSelect={() => {
                                            onChange(item);
                                            setOpen(false);
                                        }}
                                    >
                                        {item.label}
                                    </Command.Item>
                                ))}
                            </Command.List>
                        </Command>
                    </Popover.Content>
                </Popover.Portal>
            </Popover.Root>
        </div>
    );
}
