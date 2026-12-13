import { useState } from "react";

// Mostra a foto se o arquivo existir; senão, um placeholder com o rótulo.
export default function SmartImage({ src, alt, label, className = "" }) {
  const [failed, setFailed] = useState(false);

  if (!src || failed) {
    return (
      <div className={`photo-empty ${className}`} role="img" aria-label={alt || label}>
        <span>{label || alt}</span>
        <small>Espaço para foto</small>
      </div>
    );
  }

  return (
    <img
      className={className}
      src={src}
      alt={alt || label}
      loading="lazy"
      onError={() => setFailed(true)}
    />
  );
}
