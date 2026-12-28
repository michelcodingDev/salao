import { createContext, useContext, useEffect, useState } from "react";
import { getSite } from "./api";

const SiteContext = createContext(null);

function mapAttraction(item) {
  if (!item) return null;
  return {
    id: item.id,
    title: item.title,
    selo: item.selo,
    description: item.description,
    src: item.image,
    accent: item.accent,
    credit: item.credit,
    creditUrl: item.credit_url,
  };
}

function mapGalleryPhoto(item) {
  if (!item) return null;
  const num = (value, fallback = 0) => (typeof value === "number" && Number.isFinite(value) ? value : fallback);
  const str = (value, fallback = "0") => (value === null || value === undefined || value === "" ? fallback : String(value));
  return {
    src: item.image,
    label: item.label,
    x: `${num(item.position_x)}%`,
    y: `${num(item.position_y)}%`,
    z: num(item.depth_z),
    r: `${str(item.rotation)}deg`,
    l: `${num(item.width)}rem`,
    xm: `${num(item.mobile_x)}%`,
    ym: `${num(item.mobile_y)}%`,
    cor: item.color,
  };
}

function parseJsonArray(value, fallback = []) {
  if (!value) return fallback;
  if (Array.isArray(value)) return value;
  if (typeof value === "string") {
    try {
      return JSON.parse(value);
    } catch {
      return fallback;
    }
  }
  return fallback;
}

function mapMenuItem(item) {
  if (!item) return null;
  return {
    id: item.id,
    name: item.name,
    short: item.short_name,
    category: item.category,
    description: item.description,
    tags: parseJsonArray(item.tags, []),
    icon: item.icon,
    accent: item.accent,
    src: item.image,
    packages: parseJsonArray(item.packages, []),
  };
}

function parsePrices(value) {
  let parsed = value;

  for (let depth = 0; depth < 3 && typeof parsed === "string"; depth += 1) {
    try {
      parsed = JSON.parse(parsed);
    } catch {
      return {};
    }
  }

  return parsed && typeof parsed === "object" && !Array.isArray(parsed) ? parsed : {};
}

function mapPackage(pkg) {
  if (!pkg) return null;
  const prices = parsePrices(pkg.prices);
  const features = Array.isArray(pkg.features)
    ? pkg.features.map((f) => (typeof f === "object" ? f.text : f))
    : [];
  return {
    ...pkg,
    prices,
    price: prices[30] ?? null,
    features,
  };
}

function mapVideo(item) {
  if (!item) return null;
  return {
    id: item.id,
    title: item.title,
    subtitle: item.subtitle,
    src: item.src,
    type: item.type,
    cover: item.cover,
    sort_order: item.sort_order,
    is_active: item.is_active,
    is_main: item.is_main,
  };
}

export default function SiteProvider({ children }) {
  const [attractions, setAttractions] = useState([]);
  const [gallery, setGallery] = useState([]);
  const [menuItems, setMenuItems] = useState([]);
  const [packages, setPackages] = useState([]);
  const [testimonials, setTestimonials] = useState([]);
  const [faqs, setFaqs] = useState([]);
  const [videos, setVideos] = useState([]);
  const [contact, setContact] = useState({ whatsappNumber: "0", whatsappMessage: "", email: "" });
  const [status, setStatus] = useState("loading");
  const [videosReady, setVideosReady] = useState(false);

  useEffect(() => {
    let cancelado = false;

    async function carregar() {
      console.log("[SiteProvider] Carregando payload único do site...");

      let data = {};
      try {
        data = await getSite();
      } catch (erro) {
        // A API pode estar fora: o site segue renderizando com listas vazias
        console.error("[SiteProvider] Falha ao carregar conteúdo:", erro);
      }

      if (cancelado) return;

      const lista = (chave) => (Array.isArray(data[chave]) ? data[chave] : []);

      setAttractions(lista("attractions").map(mapAttraction));
      setGallery(lista("gallery").map(mapGalleryPhoto));
      setMenuItems(lista("menu").map(mapMenuItem));
      setPackages(lista("packages").map(mapPackage));
      setTestimonials(lista("testimonials"));
      setFaqs(lista("faqs"));
      setVideos(lista("videos").map(mapVideo));
      setVideosReady(true);
      setContact(
        Object.fromEntries(
          lista("site_settings")
            .filter((s) => ["whatsapp_number", "whatsapp_message", "email", "hero_title", "hero_lead", "hero_video"].includes(s.key))
            .map((s) => [s.key, s.value])
        )
      );
      setStatus("ready");
      console.log("[SiteProvider] Status definido como: ready");
    }

    carregar();

    return () => {
      cancelado = true;
    };
  }, []);

  const value = {
    status,
    attractions,
    gallery,
    menuItems,
    packages,
    testimonials,
    faqs,
    videos,
    contact,
    videosReady,
  };

  return <SiteContext.Provider value={value}>{children}</SiteContext.Provider>;
}

export function useSite() {
  const ctx = useContext(SiteContext);
  if (!ctx) throw new Error("useSite deve ser usado dentro de <SiteProvider>");
  return ctx;
}
