import { useState } from "react";
import Header from "./components/Header";
import SiteLoading from "./components/SiteLoading";
import Hero from "./components/Hero";
import Espaco from "./components/Espaco";
import Gastronomia from "./components/Gastronomia";
import Momentos from "./components/Momentos";
import Plans from "./components/Plans";
import Posts from "./components/Posts";
import Testimonials from "./components/Testimonials";
import Faq from "./components/Faq";
import Videos from "./components/Videos";
import Closing from "./components/Closing";
import Footer from "./components/Footer";
import SiteProvider, { useSite } from "./lib/SiteContext";

function Site() {
  const [guests, setGuests] = useState(50);
  const { status } = useSite();

  if (status !== "ready") {
    return <SiteLoading />;
  }

  return (
    <>
      <a className="skip" href="#conteudo">
        Ir para o conteúdo
      </a>
      <Header />
      <main id="conteudo" className="site-content">
        <Hero />
        <Videos />
        <Espaco />
        <Gastronomia />
        <Momentos />
        <Plans guests={guests} onGuestsChange={setGuests} />
        <Testimonials />
        <Faq />
        <Closing />
      </main>
      <Footer />
    </>
  );
}

export default function App() {
  return (
    <SiteProvider>
      <Site />
    </SiteProvider>
  );
}
