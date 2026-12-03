import "@css/front/components/combobox.css";
import "@css/front/components/field-error.css";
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
    error?: string;
    disabled?: boolean;
};

export default function Combobox({
    label,
    placeholder,
    value,
    onChange,
    onSearch,
    items,
    error,
    disabled,
}: ComboboxProps) {
    const [open, setOpen] = useState(false);
    const [query, setQuery] = useState("");

    const handleOpenChange = (nextOpen: boolean) => {
        setOpen(nextOpen);

        if (nextOpen) {
            onSearch(query);
        }
    };

    return (
        <div>
            <label className="combobox__label text-neutral-400">{label}</label>

            <Popover.Root open={open} onOpenChange={handleOpenChange}>
                <Popover.Trigger
                    type="button"
                    disabled={disabled}
                    className="combobox__trigger border-neutral-200"
                >
                    <span
                        className={
                            value ? "combobox__value" : "combobox__placeholder"
                        }
                    >
                        {value?.label ?? placeholder}
                    </span>
                    <span className="material-symbols-outlined combobox__icon">
                        expand_more
                    </span>
                </Popover.Trigger>
                <Popover.Portal>
                    <Popover.Content
                        align="start"
                        sideOffset={4}
                        className="combobox__content"
                    >
                        <Command shouldFilter={false}>
                            <Command.Input
                                className="combobox__input"
                                placeholder={placeholder}
                                value={query}
                                onValueChange={(text) => {
                                    setQuery(text);
                                    onSearch(text);
                                }}
                            />
                            <Command.List className="combobox__list">
                                <Command.Empty className="combobox__empty">
                                    Нічого не знайдено
                                </Command.Empty>
                                {items.map((item) => (
                                    <Command.Item
                                        key={item.value}
                                        value={item.value}
                                        className="combobox__item"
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

            {error && <p className="field-error text-primary">{error}</p>}
        </div>
    );
}
