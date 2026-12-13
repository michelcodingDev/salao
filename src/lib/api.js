const BASE = import.meta.env.VITE_API_URL ?? "/api/v1";

// Reaproveita requisições em voo: o StrictMode do React monta o provider
// duas vezes em dev e dispararia cada endpoint duas vezes seguidas.
const emVoo = new Map();

async function getJson(path) {
  const url = `${BASE}${path}`;
  if (!emVoo.has(url)) {
    const request = fetch(url, { signal: AbortSignal.timeout(20000) })
      .then(async (response) => {
        if (!response.ok) {
          throw new Error(`API ${response.status} — ${path}`);
        }
        return response.json();
      })
      .finally(() => emVoo.delete(url));
    emVoo.set(url, request);
  }
  return emVoo.get(url);
}

export const getSite = () => getJson("/site");
export const getAttractions = () => getJson("/attractions");
export const getMenu = () => getJson("/menu");
export const getGallery = () => getJson("/gallery");
export const getPackages = (guests = 30) => getJson(`/packages?guests=${guests}`);
export const getTestimonials = () => getJson("/testimonials");
export const getFaqs = () => getJson("/faqs");
export const getSiteSettings = () => getJson("/site-settings");
export const getVideos = () => getJson("/videos");
