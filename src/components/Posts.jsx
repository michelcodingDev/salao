import { POSTS } from "../data/posts";

export default function Posts() {
  return (
    <section className="section" id="posts">
      <div className="container">
        <div className="section-head section-head-center">
          <p className="eyebrow">Conteúdo</p>
          <h2>Conteúdo para a sua festa</h2>
          <p className="lead">Pacotes, buffet, espaço e experiências — tudo o que você precisa saber antes de reservar.</p>
        </div>

        <div className="posts-grid">
          {POSTS.map((post) => (
            <article className="post-card" key={post.id}>
              <img className="post-card-img" src={post.image} alt={post.alt} loading="lazy" decoding="async" />
              <div className="post-card-body">
                <p className="eyebrow">{post.category}</p>
                <h3 className="post-card-title">{post.title}</h3>
                {post.body.map((paragraph, index) => (
                  <p className="post-card-text" key={index}>
                    {paragraph}
                  </p>
                ))}
              </div>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}