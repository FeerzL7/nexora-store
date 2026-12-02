-- ============================================================
-- NEXORA - pedidos pagados con Stripe
-- Ejecutar en la base 'tienda_ropa' (local y en InfinityFree).
-- ============================================================

CREATE TABLE IF NOT EXISTS pedidos (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente    INT NOT NULL,
  stripe_sesion VARCHAR(255) NOT NULL,
  subtotal      DECIMAL(10,2) NOT NULL,
  descuento     DECIMAL(10,2) NOT NULL,
  envio         DECIMAL(10,2) NOT NULL,
  total         DECIMAL(10,2) NOT NULL,
  estatus       VARCHAR(20)  NOT NULL DEFAULT 'pagado',
  fecha         DATETIME     NOT NULL,
  UNIQUE KEY stripe_sesion (stripe_sesion)   -- recargar la página de éxito no duplica el pedido
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

CREATE TABLE IF NOT EXISTS pedido_detalle (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido   INT NOT NULL,
  id_producto INT NOT NULL,
  nombre      VARCHAR(200) NOT NULL,
  color       VARCHAR(40)  DEFAULT NULL,
  precio      DECIMAL(10,2) NOT NULL,
  cantidad    INT NOT NULL,
  KEY id_pedido (id_pedido),
  CONSTRAINT pedido_detalle_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
