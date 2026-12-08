import type { SuccessOrderProps } from "@/types/pages/success-order";
import Header from "../../Components/Header";
import Footer from "../../Components/Footer";
import Body from "./Body";

export default function SuccessOrder(props: SuccessOrderProps) {
    return (
        <>
            <Header />
            <main className="min-h-screen flex flex-col items-center">
                <Body {...props} />
            </main>
            <Footer />
        </>
    );
}
