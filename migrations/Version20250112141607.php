<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250112141607 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, api_token VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fdoc (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, parent_id INT DEFAULT NULL, login VARCHAR(255) DEFAULT NULL, password VARCHAR(255) DEFAULT NULL, api_key VARCHAR(255) DEFAULT NULL, app VARCHAR(255) DEFAULT NULL, corp_id VARCHAR(255) DEFAULT NULL, access_token LONGTEXT DEFAULT NULL, refresh_token VARCHAR(255) DEFAULT NULL, exp DATETIME DEFAULT NULL, is_removed TINYINT(1) DEFAULT 0, bank_bic VARCHAR(255) DEFAULT NULL, bank_correspondent_account VARCHAR(255) DEFAULT NULL, bank_settlement_account VARCHAR(255) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_460953B5A76ED395 (user_id), INDEX IDX_460953B5727ACA70 (parent_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fdoc_client_field (id INT AUTO_INCREMENT NOT NULL, property_type VARCHAR(50) DEFAULT NULL, first_name VARCHAR(255) DEFAULT NULL, last_name VARCHAR(255) DEFAULT NULL, middle_name VARCHAR(255) DEFAULT NULL, birth_date DATE DEFAULT NULL, passport_series_number VARCHAR(255) DEFAULT NULL, passport_issued_date DATE DEFAULT NULL, passport_department_code VARCHAR(255) DEFAULT NULL, passport_issued_by VARCHAR(255) DEFAULT NULL, registration_address VARCHAR(255) DEFAULT NULL, phone_number VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, object_address VARCHAR(255) DEFAULT NULL, cadastral_number VARCHAR(255) DEFAULT NULL, land_cadastral_number VARCHAR(255) DEFAULT NULL, property_cost VARCHAR(255) DEFAULT NULL, commission_cost VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fdoc_contract (id INT AUTO_INCREMENT NOT NULL, client_id INT DEFAULT NULL, status_id INT DEFAULT NULL, responsible_employee_id INT DEFAULT NULL, template_id INT DEFAULT NULL, contract_number VARCHAR(255) NOT NULL, created_at DATETIME DEFAULT NULL, signed_contract_link VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_528CB06C19EB6921 (client_id), INDEX IDX_528CB06C6BF700BD (status_id), INDEX IDX_528CB06CFFE447E0 (responsible_employee_id), INDEX IDX_528CB06C5DA0FB8 (template_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fdoc_contract_status (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) DEFAULT NULL, is_removed TINYINT(1) DEFAULT 0 NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fdoc_contract_status_history (id INT AUTO_INCREMENT NOT NULL, contract_id INT DEFAULT NULL, old_status_id INT DEFAULT NULL, new_status_id INT DEFAULT NULL, changed_at DATETIME NOT NULL, INDEX IDX_36ED456F2576E0FD (contract_id), INDEX IDX_36ED456F2E43440C (old_status_id), INDEX IDX_36ED456F596805D2 (new_status_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE fdoc_template (id INT AUTO_INCREMENT NOT NULL, parent_id INT DEFAULT NULL, name VARCHAR(255) DEFAULT NULL, template LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, is_removed TINYINT(1) DEFAULT 0 NOT NULL, INDEX IDX_2C6387B6727ACA70 (parent_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE fdoc ADD CONSTRAINT FK_460953B5A76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE fdoc ADD CONSTRAINT FK_460953B5727ACA70 FOREIGN KEY (parent_id) REFERENCES fdoc (id)');
        $this->addSql('ALTER TABLE fdoc_contract ADD CONSTRAINT FK_528CB06C19EB6921 FOREIGN KEY (client_id) REFERENCES fdoc_client_field (id)');
        $this->addSql('ALTER TABLE fdoc_contract ADD CONSTRAINT FK_528CB06C6BF700BD FOREIGN KEY (status_id) REFERENCES fdoc_contract_status (id)');
        $this->addSql('ALTER TABLE fdoc_contract ADD CONSTRAINT FK_528CB06CFFE447E0 FOREIGN KEY (responsible_employee_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE fdoc_contract ADD CONSTRAINT FK_528CB06C5DA0FB8 FOREIGN KEY (template_id) REFERENCES fdoc_template (id)');
        $this->addSql('ALTER TABLE fdoc_contract_status_history ADD CONSTRAINT FK_36ED456F2576E0FD FOREIGN KEY (contract_id) REFERENCES fdoc_contract (id)');
        $this->addSql('ALTER TABLE fdoc_contract_status_history ADD CONSTRAINT FK_36ED456F2E43440C FOREIGN KEY (old_status_id) REFERENCES fdoc_contract_status (id)');
        $this->addSql('ALTER TABLE fdoc_contract_status_history ADD CONSTRAINT FK_36ED456F596805D2 FOREIGN KEY (new_status_id) REFERENCES fdoc_contract_status (id)');
        $this->addSql('ALTER TABLE fdoc_template ADD CONSTRAINT FK_2C6387B6727ACA70 FOREIGN KEY (parent_id) REFERENCES fdoc_template (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE fdoc DROP FOREIGN KEY FK_460953B5A76ED395');
        $this->addSql('ALTER TABLE fdoc DROP FOREIGN KEY FK_460953B5727ACA70');
        $this->addSql('ALTER TABLE fdoc_contract DROP FOREIGN KEY FK_528CB06C19EB6921');
        $this->addSql('ALTER TABLE fdoc_contract DROP FOREIGN KEY FK_528CB06C6BF700BD');
        $this->addSql('ALTER TABLE fdoc_contract DROP FOREIGN KEY FK_528CB06CFFE447E0');
        $this->addSql('ALTER TABLE fdoc_contract DROP FOREIGN KEY FK_528CB06C5DA0FB8');
        $this->addSql('ALTER TABLE fdoc_contract_status_history DROP FOREIGN KEY FK_36ED456F2576E0FD');
        $this->addSql('ALTER TABLE fdoc_contract_status_history DROP FOREIGN KEY FK_36ED456F2E43440C');
        $this->addSql('ALTER TABLE fdoc_contract_status_history DROP FOREIGN KEY FK_36ED456F596805D2');
        $this->addSql('ALTER TABLE fdoc_template DROP FOREIGN KEY FK_2C6387B6727ACA70');
        $this->addSql('DROP TABLE fdoc');
        $this->addSql('DROP TABLE fdoc_client_field');
        $this->addSql('DROP TABLE fdoc_contract');
        $this->addSql('DROP TABLE fdoc_contract_status');
        $this->addSql('DROP TABLE fdoc_contract_status_history');
        $this->addSql('DROP TABLE fdoc_template');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
