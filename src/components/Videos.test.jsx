import { describe, it, expect, vi } from "vitest";
import { render, screen } from "@testing-library/react";
import Videos from "./Videos";

const { mockState } = vi.hoisted(() => ({
  mockState: { videos: [], status: "ready" },
}));

vi.mock("../lib/SiteContext", () => ({
  useSite: () => mockState,
}));

function makeVideos(count) {
  return Array.from({ length: count }, (_, index) => ({
    id: index + 1,
    title: `Vídeo ${index + 1}`,
    subtitle: `Legenda ${index + 1}`,
    src: "https://www.youtube.com/embed/abc123XYZ09",
    type: "youtube",
    cover: "./images/espaco/salao.webp",
    sort_order: index + 1,
    is_active: true,
    is_main: false,
  }));
}

describe("Videos", () => {
  it("renders the section with the plain grid for up to 3 videos", () => {
    mockState.videos = makeVideos(3);
    const { container } = render(<Videos />);
    const grid = container.querySelector(".videos-grid");

    expect(grid).toBeInTheDocument();
    expect(grid?.className).toBe("videos-grid");
    expect(container.querySelectorAll(".video-card")).toHaveLength(3);
  });

  it("turns into the mobile-style carousel when there are more than 3 videos", () => {
    mockState.videos = makeVideos(4);
    const { container } = render(<Videos />);
    const grid = container.querySelector(".videos-grid");

    expect(grid?.className).toBe("videos-grid videos-grid--carousel");
    expect(container.querySelectorAll(".video-card")).toHaveLength(4);
  });

  it("shows the carousel arrows when there are more than 3 videos", () => {
    mockState.videos = makeVideos(4);
    const { container } = render(<Videos />);

    expect(container.querySelectorAll(".videos-seta")).toHaveLength(2);
    expect(screen.getByLabelText("Mostrar vídeos anteriores")).toBeInTheDocument();
    expect(screen.getByLabelText("Mostrar próximos vídeos")).toBeInTheDocument();
    expect(container.querySelector(".videos-carousel")).toBeInTheDocument();
  });

  it("does not show carousel arrows with up to 3 videos", () => {
    mockState.videos = makeVideos(3);
    const { container } = render(<Videos />);

    expect(container.querySelector(".videos-seta")).toBeNull();
    expect(container.querySelector(".videos-carousel")).toBeNull();
  });

  it("renders nothing when there are no videos", () => {
    mockState.videos = [];
    const { container } = render(<Videos />);

    expect(container.querySelector(".section-videos")).toBeNull();
  });
});