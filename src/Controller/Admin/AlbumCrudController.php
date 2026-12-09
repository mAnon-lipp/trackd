<?php

namespace App\Controller\Admin;

use App\Entity\Album;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Album>
 */
class AlbumCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Album::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title'),
            AssociationField::new('artist')
                ->autocomplete(),
            AssociationField::new('genre')
                ->autocomplete(),
            TextField::new('label'),
            ImageField::new('coverUrl')
                ->setUploadDir('public/uploads/covers')
                ->setBasePath('uploads/covers')
                ->setUploadedFileNamePattern('[slug]-[uuid].[extension]'),
            DateTimeField::new('releaseDate'),
            DateTimeField::new('createdAt')
                ->hideOnForm(),
            DateTimeField::new('deletedAt', 'Archivé le')
                ->setRequired(false),
        ];
    }

    public function deleteEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        $entityInstance->setDeletedAt(new \DateTimeImmutable());
        $entityManager->flush();
        $this->addFlash('success', 'Album archivé.');
    }

    public function createEntity(string $entityFqcn): object
    {
        $album = new Album();
        $album->setCreatedAt(new \DateTimeImmutable());

        return $album;
    }
}
