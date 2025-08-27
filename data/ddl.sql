-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='TRADITIONAL,ALLOW_INVALID_DATES';

-- -----------------------------------------------------
-- Schema hollyood
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema hollyood
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `hollyood` DEFAULT CHARACTER SET utf8 ;
USE `hollyood` ;

-- -----------------------------------------------------
-- Table `hollyood`.`Filme`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `hollyood`.`Filme` (
  `idFilme` INT NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(45) NULL,
  `ano` INT NULL,
  PRIMARY KEY (`idFilme`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `hollyood`.`Ator`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `hollyood`.`Ator` (
  `idAtor` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(45) NULL,
  PRIMARY KEY (`idAtor`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `hollyood`.`Participa`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `hollyood`.`Participa` (
  `Ator_idAtor` INT NOT NULL,
  `Filme_idFilme` INT NOT NULL,
  PRIMARY KEY (`Ator_idAtor`, `Filme_idFilme`),
  INDEX `fk_Ator_has_Filme_Filme1_idx` (`Filme_idFilme` ASC),
  INDEX `fk_Ator_has_Filme_Ator_idx` (`Ator_idAtor` ASC),
  CONSTRAINT `fk_Ator_has_Filme_Ator`
    FOREIGN KEY (`Ator_idAtor`)
    REFERENCES `hollyood`.`Ator` (`idAtor`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Ator_has_Filme_Filme1`
    FOREIGN KEY (`Filme_idFilme`)
    REFERENCES `hollyood`.`Filme` (`idFilme`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `hollyood`.`Dirige`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `hollyood`.`Dirige` (
  `Filme_idFilme` INT NOT NULL,
  `Ator_idAtor` INT NOT NULL,
  PRIMARY KEY (`Filme_idFilme`, `Ator_idAtor`),
  INDEX `fk_Filme_has_Ator_Ator1_idx` (`Ator_idAtor` ASC),
  INDEX `fk_Filme_has_Ator_Filme1_idx` (`Filme_idFilme` ASC),
  CONSTRAINT `fk_Filme_has_Ator_Filme1`
    FOREIGN KEY (`Filme_idFilme`)
    REFERENCES `hollyood`.`Filme` (`idFilme`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Filme_has_Ator_Ator1`
    FOREIGN KEY (`Ator_idAtor`)
    REFERENCES `hollyood`.`Ator` (`idAtor`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;