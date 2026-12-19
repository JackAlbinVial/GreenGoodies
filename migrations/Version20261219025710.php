<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261219025710 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE "order" ADD validated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL');
        $this->addSql('ALTER TABLE "order" ADD total NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE order_item DROP CONSTRAINT fk_52ea1f09a15a2e17');
        $this->addSql('ALTER TABLE order_item ADD quantity INT NOT NULL');
        $this->addSql('ALTER TABLE order_item ADD unit_price NUMERIC(10, 2) NOT NULL');
        $this->addSql('ALTER TABLE order_item ADD product_id INT NOT NULL');
        $this->addSql('ALTER TABLE order_item ALTER customer_order_id SET NOT NULL');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F09A15A2E17 FOREIGN KEY (customer_order_id) REFERENCES "order" (id) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F094584665A FOREIGN KEY (product_id) REFERENCES product (id) NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_52EA1F094584665A ON order_item (product_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE "order" DROP validated_at');
        $this->addSql('ALTER TABLE "order" DROP total');
        $this->addSql('ALTER TABLE order_item DROP CONSTRAINT FK_52EA1F09A15A2E17');
        $this->addSql('ALTER TABLE order_item DROP CONSTRAINT FK_52EA1F094584665A');
        $this->addSql('DROP INDEX IDX_52EA1F094584665A');
        $this->addSql('ALTER TABLE order_item DROP quantity');
        $this->addSql('ALTER TABLE order_item DROP unit_price');
        $this->addSql('ALTER TABLE order_item DROP product_id');
        $this->addSql('ALTER TABLE order_item ALTER customer_order_id DROP NOT NULL');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT fk_52ea1f09a15a2e17 FOREIGN KEY (customer_order_id) REFERENCES "order" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
    }
}
