<?php

namespace App\Controller\Admin;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * @extends AbstractCrudController<User>
 */
class UserCrudController extends AbstractCrudController
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureFields(string $pageName): iterable
    {
        $passwordField = TextField::new('password', 'Mot de passe')
            ->setFormType(PasswordType::class)
            ->onlyOnForms()
            ->setRequired($pageName === Crud::PAGE_NEW);

        if ($pageName === Crud::PAGE_NEW) {
            $passwordField->setFormTypeOption('constraints', [
                new NotBlank(message: 'Saisissez un mot de passe.'),
            ]);
        }

        return [
            TextField::new('username', 'Nom d’utilisateur'),
            TextField::new('email', 'Adresse e-mail'),
            $passwordField,
            ChoiceField::new('roles', 'Rôles')
                ->setChoices([
                    'Utilisateur' => 'ROLE_USER',
                    'Administrateur' => 'ROLE_ADMIN',
                ])
                ->allowMultipleChoices(),
            DateTimeField::new('createdAt', 'Inscrit le'),
            DateTimeField::new('cguValidatedAt', 'Conditions acceptées le'),
        ];
    }

    /**
     * @param object $entityInstance
     */
    public function persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if (!$entityInstance instanceof User) {
            throw new \InvalidArgumentException('Expected a User entity.');
        }

        $this->hashPassword($entityInstance);
        parent::persistEntity($entityManager, $entityInstance);
    }

    /**
     * @param object $entityInstance
     */
    public function updateEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        if (!$entityInstance instanceof User) {
            throw new \InvalidArgumentException('Expected a User entity.');
        }

        $originalPassword = $entityManager->getUnitOfWork()->getOriginalEntityData($entityInstance)['password'] ?? null;
        if ($entityInstance->getPassword() === null || $entityInstance->getPassword() === '') {
            $entityInstance->setPassword($originalPassword);
        } else {
            $this->hashPassword($entityInstance);
        }

        parent::updateEntity($entityManager, $entityInstance);
    }

    private function hashPassword(User $user): void
    {
        $user->setPassword($this->passwordHasher->hashPassword($user, (string) $user->getPassword()));
    }
}
